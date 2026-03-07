<?php

namespace App\Repositories;

use App\Interfaces\RolesPermissionsInterface;
use App\Models\User;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsRepo implements RolesPermissionsInterface
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function getRoles(): \Illuminate\Database\Eloquent\Collection
    {
        return Role::with('permissions')->get();
    }

    public function getPermissions(): \Illuminate\Database\Eloquent\Collection
    {
        return Permission::all();
    }

    public function getUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::with('roles')->get();
    }

    public function createRole(Role $role): bool
    {
        return $role->save();
    }

    public function deleteRole(Role $role): ?bool
    {
        return $role->delete();
    }

    public function createPermission(Permission $permission): bool
    {
        return $permission->save();
    }

    public function deletePermission(Permission $permission): ?bool
    {
        return $permission->delete();
    }

    public function assignPermissions(Role $role, mixed $permissions): array
    {
        return $role->permissions()->sync($permissions);
    }

    public function assignRoles(User $user, mixed $roles): array
    {
        return $user->roles()->sync($roles);
    }
}
