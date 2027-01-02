<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(): JsonResponse { return response()->json(Category::query()->orderBy('name')->paginate(15)); }
    public function show(Category $category): Category { return $category; }
    public function store(Request $request): JsonResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $data = $request->validate(['name' => ['required','string','max:255','unique:categories,name']]);
        return response()->json(Category::create($data), 201);
    }
    public function update(Request $request, Category $category): Category
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        $data = $request->validate(['name' => ['required','string','max:255','unique:categories,name,'.$category->id]]);
        $category->update($data); return $category->fresh();
    }
    public function destroy(Request $request, Category $category): JsonResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403); $category->delete();
        return response()->json(['message' => 'Kategori berhasil dihapus.']);
    }
}
