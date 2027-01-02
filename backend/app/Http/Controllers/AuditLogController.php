<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        abort_unless($user->isSuperAdmin() || $user->isAdmin(), 403);
        $query = AuditLog::query()->with('actor')->latest('created_at');
        if (! $user->isSuperAdmin()) {
            $query->whereHas('actor', fn ($q) => $q->where('division_id', $user->division_id));
        }
        return response()->json($query->paginate(20));
    }
}
