<?php

namespace App\Http\Controllers;

use App\Enums\QrStatus;
use App\Models\Division;
use App\Models\Item;
use App\Models\QrCode;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QrCodeController extends Controller
{
    public function batches(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = QrCode::query()->select('batch_code', 'division_id')
            ->selectRaw('COUNT(*) as quantity')
            ->with('division:code,name')
            ->groupBy('batch_code', 'division_id');

        if (! $user->isSuperAdmin()) {
            abort_unless($user->isAdmin() && $user->division_id, 403);
            $query->where('division_id', $user->division_id);
        }

        return response()->json($query->orderByDesc('batch_code')->paginate(20));
    }

    public function batch(Request $request, string $batchCode): JsonResponse
    {
        $user = $request->user();
        $query = QrCode::query()->with('division:code,name')->where('batch_code', $batchCode);

        if (! $user->isSuperAdmin()) {
            abort_unless($user->isAdmin() && $user->division_id, 403);
            $query->where('division_id', $user->division_id);
        }

        return response()->json($query->get());
    }

    public function createBatch(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->isSuperAdmin() || ($user->isAdmin() && $user->division_id), 403);

        $data = $request->validate([
            'division_code' => ['nullable', 'string', 'exists:divisions,code'],
            'quantity' => ['required', 'integer', 'min:1', 'max:1000'],
        ]);

        $divisionCode = $user->isSuperAdmin() ? ($data['division_code'] ?? null) : $user->division_id;
        abort_if($divisionCode === null, 422, 'division_code wajib diisi untuk Super Admin.');
        $batchCode = 'BATCH-'.Str::upper(Str::random(12));

        $qrs = DB::transaction(function () use ($divisionCode, $data, $batchCode) {
            $rows = collect(range(1, $data['quantity']))->map(fn () => [
                'token' => Str::random(32),
                'batch_code' => $batchCode,
                'division_id' => $divisionCode,
                'status' => QrStatus::Unclaimed->value,
                'created_at' => now(),
                'updated_at' => now(),
            ])->all();
            QrCode::insert($rows);
            return QrCode::where('batch_code', $batchCode)->get();
        });

        return response()->json(['batch_code' => $batchCode, 'quantity' => $qrs->count(), 'qr_codes' => $qrs], 201);
    }

    public function revoke(Request $request, QrCode $qrCode): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->isSuperAdmin() || ($user->isAdmin() && $user->inDivision($qrCode->division_id)), 403);
        abort_if($qrCode->status === QrStatus::Revoked, 409, 'QR sudah direvoke.');
        abort_if($qrCode->item()->exists(), 409, 'QR yang sudah memiliki barang tidak dapat direvoke melalui endpoint ini.');

        $qrCode->forceFill(['status' => QrStatus::Revoked])->save();
        return response()->json(['message' => 'QR berhasil direvoke.', 'qr_code' => $qrCode->fresh()]);
    }

    public function show(string $token): JsonResponse
    {
        $qr = QrCode::query()->with(['division', 'item.category'])->where('token', $token)->first();

        abort_unless($qr, 404, 'QR tidak ditemukan.');

        if ($qr->status !== QrStatus::Active) {
            return response()->json([
                'message' => $qr->status === QrStatus::Unclaimed
                    ? 'QR belum diklaim.'
                    : 'QR tidak aktif.',
                'qr_status' => $qr->status->value,
            ]);
        }

        $item = $qr->item;
        abort_unless($item, 404, 'Barang tidak ditemukan.');

        $user = request()->user();
        if (! $item->is_public && (! $user || (! $user->isSuperAdmin() && ! $user->inDivision($item->division_id)))) {
            abort(403, 'Anda tidak memiliki akses untuk melihat barang ini.');
        }

        return response()->json([
            'id' => $item->id,
            'code' => $item->code,
            'name' => $item->name,
            'status' => $item->status,
            'description' => $item->description,
            'image_url' => $item->image_url,
            'division' => $item->division?->name,
            'category' => $item->category?->name,
            'location' => $user ? $item->location : null,
            'is_public' => $item->is_public,
        ]);
    }

    public function claim(Request $request, string $token): JsonResponse
    {
        $user = $request->user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $item = DB::transaction(function () use ($token, $user, $data) {
            $qr = QrCode::query()->where('token', $token)->lockForUpdate()->first();
            abort_unless($qr, 404, 'QR tidak ditemukan.');
            abort_if($qr->status !== QrStatus::Unclaimed, 409, 'QR sudah tidak dapat diklaim.');
            abort_unless($user->isSuperAdmin() || $user->inDivision($qr->division_id), 403, 'QR bukan milik divisi Anda.');

            $division = Division::findOrFail($qr->division_id);
            $next = (int) Item::withTrashed()
                ->where('division_id', $division->code)
                ->lockForUpdate()
                ->count() + 1;

            $item = Item::forceCreate(array_merge($data, [
                'qr_code_id' => $qr->id,
                'division_id' => $qr->division_id,
                'created_by' => $user->id,
                'code' => $division->code.'-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT),
                'status' => 'TERSEDIA',
            ]));

            $qr->forceFill([
                'status' => QrStatus::Active,
                'claimed_by' => $user->id,
                'claimed_at' => now(),
            ])->save();

            return $item;
        });

        return response()->json($item->load(['category', 'division', 'qrCode']), 201);
    }
}
