<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Division;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserManagementController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user(); abort_unless($user->isSuperAdmin() || $user->isAdmin(), 403);
        $query = User::query()->with('division');
        if ($user->isAdmin()) $query->where('division_id', $user->division_id)->where('role', Role::User->value);
        return response()->json($query->paginate(15));
    }
    public function show(Request $request, User $target): User
    { $this->authorizeTarget($request->user(), $target); return $target->load('division'); }
    public function store(Request $request): JsonResponse
    {
        $actor = $request->user(); abort_unless($actor->isSuperAdmin() || $actor->isAdmin(), 403);
        $data = $request->validate(['name'=>'required|string|max:255','email'=>'required|email|unique:users,email','password'=>'required|string|min:8','role'=>['sometimes',Rule::enum(Role::class)],'division_code'=>['nullable','string','exists:divisions,code']]);
        $role = $actor->isAdmin() ? Role::User->value : ($data['role'] ?? Role::User->value);
        $division = $actor->isAdmin() ? $actor->division_id : ($data['division_code'] ?? null);
        abort_if($role !== Role::SuperAdmin->value && ! $division, 422, 'division_code wajib diisi.');
        $target = User::create(['name'=>$data['name'],'email'=>$data['email'],'password'=>$data['password'],'role'=>$role,'division_id'=>$division]);
        return response()->json($target->load('division'), 201);
    }
    public function update(Request $request, User $target): User
    { $this->authorizeTarget($request->user(), $target); $data=$request->validate(['name'=>'sometimes|string|max:255','email'=>['sometimes','email',Rule::unique('users','email')->ignore($target->id)]]); $target->update($data); return $target->fresh('division'); }
    public function moveDivision(Request $request, User $target): User
    { $this->authorizeTarget($request->user(), $target); $data=$request->validate(['division_code'=>'required|string|exists:divisions,code']); $target->update(['division_id'=>$data['division_code']]); return $target->fresh('division'); }
    public function destroy(Request $request, User $target): JsonResponse { $this->authorizeTarget($request->user(), $target); abort_if($target->isLastSuperAdmin(),409,'Super Admin terakhir tidak boleh dihapus.'); $target->delete(); return response()->json(['message'=>'Akun berhasil dihapus.']); }
    private function authorizeTarget(User $actor, User $target): void { abort_unless($actor->isSuperAdmin() || ($actor->isAdmin() && $target->isUser() && $actor->inDivision($target->division_id)), 403); }
}
