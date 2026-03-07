<?php

namespace App\Services;

use App\Interfaces\RolesPermissionsInterface;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionsService
{
    /**
     * Create a new class instance.
     */
    public RolesPermissionsInterface $rolesPermissions;
    public function __construct(RolesPermissionsInterface $rolesPermissions)
    {
        $this->rolesPermissions = $rolesPermissions;
    }

    public function getRoles()
    {
        return $this->rolesPermissions->getRoles();
    }

    public function getPermissions()
    {
        return $this->rolesPermissions->getPermissions();
    }

    public function getUsers()
    {
        return $this->rolesPermissions->getUsers();
    }

    public function createRole(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:roles,name|max:255'
        ]);

        $role = new Role([
            'name' => $data['name']
        ]);

        return $this->rolesPermissions->createRole($role);

    }

    public function deleteRole(Role $role)
    {
        if ($role->name === 'admin' || $role->name === 'super-admin') {
            return redirect()->back()->with('error', 'Cannot delete system roles.');
        }

        return $this->rolesPermissions->deleteRole($role);
    }

    public function createPermission(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:permissions,name|max:255'
        ]);

        $permission = new Permission([
            'name' => $data['name']
        ]);
        return $this->rolesPermissions->createPermission($permission);
    }

    public function deletePermission(Permission $permission)
    {
        return $this->rolesPermissions->deletePermission($permission);
    }

    public function assignPermissions(\Illuminate\Http\Request $request, Role $role)
    {
        $data = $request->validate([
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id'
        ]);

        $permissions = $data['permissions'];

        return $this->rolesPermissions->assignPermissions($role, $permissions);

    }

    public function assignRoles(\Illuminate\Http\Request $request, \App\Models\User $user)
    {
        $data = $request->validate([
            'roles' => 'required|array',
            'roles.*' => 'exists:roles,id'
        ]);

        $roles = $data['roles'];

        return $this->rolesPermissions->assignRoles($user, $roles);
    }
}
