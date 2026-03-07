<?php

namespace App\Interfaces;

interface RolesPermissionsInterface
{
    //
    public function getRoles();

    public function getPermissions();

    public function getUsers();

    public function createRole(\Spatie\Permission\Models\Role $role);

    public function deleteRole(\Spatie\Permission\Models\Role $role);

    public function createPermission(\Spatie\Permission\Models\Permission $permission);

    public function deletePermission(\Spatie\Permission\Models\Permission $permission);

    public function assignPermissions(\Spatie\Permission\Models\Role $role, mixed $permissions);

    public function assignRoles(\App\Models\User $user, mixed $roles);
}
