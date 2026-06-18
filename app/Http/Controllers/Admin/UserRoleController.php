<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserRoleController extends Controller
{
    public function index()
    {
        $users = User::query()->with('roles','permissions')->orderBy('name')->paginate(20);
        $roles = Role::query()->orderBy('name')->get();
        $permissions = Permission::query()->orderBy('name')->get();

        return view('admin.users.index', compact('users','roles','permissions'));
    }

    public function syncRoles(Request $request, User $user, AuditService $audit)
    {
        $data = $request->validate(['role_names' => ['array'], 'role_names.*' => ['string']]);
        $user->syncRoles($data['role_names'] ?? []);
        $audit->log('user.roles.synced', User::class, $user->id, ['roles' => $data['role_names'] ?? []]);
        return back()->with('status','Role user diperbarui.');
    }

    public function syncPermissions(Request $request, User $user, AuditService $audit)
    {
        $data = $request->validate(['permission_names' => ['array'], 'permission_names.*' => ['string']]);
        $user->syncPermissions($data['permission_names'] ?? []);
        $audit->log('user.permissions.synced', User::class, $user->id, ['permissions' => $data['permission_names'] ?? []]);
        return back()->with('status','Permission user diperbarui.');
    }
}
