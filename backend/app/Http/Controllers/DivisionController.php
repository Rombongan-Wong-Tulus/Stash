<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DivisionController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        return response()->json(Division::query()->orderBy('code')->paginate(15));
    }

    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'regex:/^[A-Z]{2}-[0-9]{3}$/', 'unique:divisions,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        return response()->json(Division::create($data), 201);
    }

    public function show(Request $request, Division $division): Division
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        return $division;
    }

    public function update(Request $request, Division $division): Division
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $division->update($data);

        return $division->fresh();
    }

    public function destroy(Request $request, Division $division): JsonResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $division->delete();

        return response()->json(['message' => 'Divisi berhasil dihapus.']);
    }
}
