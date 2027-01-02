<?php

namespace App\Http\Controllers;

use App\Enums\ItemStatus;
use App\Models\Division;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Item::class);

        $user = $request->user();
        $query = Item::query()->with(['category', 'division', 'qrCode'])
            ->when($request->filled('search'), fn ($q) => $q->where(function ($q) use ($request) {
                $q->where('name', 'like', '%'.$request->string('search').'%')
                    ->orWhere('code', 'like', '%'.$request->string('search').'%');
            }))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('category_id'), fn ($q) => $q->where('category_id', $request->integer('category_id')));

        if (! $user->isSuperAdmin()) {
            $query->where('division_id', $user->division_id);
        }

        return response()->json($query->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->ensureCanCreate($user->isSuperAdmin() || $user->isAdmin());

        $data = $request->validate([
            'division_code' => ['nullable', 'string', 'exists:divisions,code'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $divisionCode = $user->isSuperAdmin()
            ? ($data['division_code'] ?? null)
            : $user->division_id;

        abort_if($divisionCode === null, 422, 'division_code wajib diisi.');
        abort_unless($user->isSuperAdmin() || $divisionCode === $user->division_id, 403);

        $item = DB::transaction(function () use ($data, $divisionCode, $user) {
            $division = Division::findOrFail($divisionCode);
            $next = (int) Item::withTrashed()
                ->where('division_id', $division->code)
                ->lockForUpdate()
                ->count() + 1;

            return Item::forceCreate(array_merge($data, [
                'division_id' => $division->code,
                'created_by' => $user->id,
                'code' => $division->code.'-'.str_pad((string) $next, 4, '0', STR_PAD_LEFT),
            ]));
        });

        return response()->json($item->load(['category', 'division']), 201);
    }

    public function show(Item $item): Item
    {
        Gate::authorize('view', $item);

        return $item->load(['category', 'division', 'qrCode']);
    }

    public function update(Request $request, Item $item): Item
    {
        Gate::authorize('update', $item);

        $data = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'category_id' => ['sometimes', 'integer', 'exists:categories,id'],
            'quantity' => ['sometimes', 'integer', 'min:1'],
            'location' => ['sometimes', 'nullable', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'image_url' => ['sometimes', 'nullable', 'url', 'max:255'],
            'is_public' => ['sometimes', 'boolean'],
        ]);

        $item->update($data);

        return $item->fresh()->load(['category', 'division', 'qrCode']);
    }

    public function destroy(Item $item): JsonResponse
    {
        Gate::authorize('delete', $item);
        $item->delete();

        return response()->json(['message' => 'Barang berhasil dihapus.']);
    }

    public function updateStatus(Request $request, Item $item): Item
    {
        Gate::authorize('updateStatus', $item);

        $data = $request->validate([
            'status' => ['required', Rule::enum(ItemStatus::class)],
        ]);

        $item->status = $data['status'];
        $item->save();

        return $item->fresh()->load(['category', 'division', 'qrCode']);
    }

    public function moveDivision(Request $request, Item $item): Item
    {
        Gate::authorize('moveDivision', $item);
        $data = $request->validate(['division_code' => ['required', 'string', 'exists:divisions,code']]);
        $item->update(['division_id' => $data['division_code']]);
        return $item->fresh()->load(['category', 'division', 'qrCode']);
    }

    private function ensureCanCreate(bool $allowed): void
    {
        abort_unless($allowed, 403, 'Anda tidak memiliki akses untuk menambah barang.');
    }

    public function updateVisibility(Request $request, Item $item): Item
    {
Gate::authorize('updateVisibility', $item);

        $data = $request->validate([
            'is_public' => ['required', 'boolean'],
        ]);

        $item->update($data);

        return $item->fresh()->load(['category', 'division', 'qrCode']);
    }
}
