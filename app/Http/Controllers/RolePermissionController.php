<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RolesPermissionsService;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionController extends Controller implements HasMiddleware
{
    public RolesPermissionsService $rolesPermissionsService;
    public function __construct(RolesPermissionsService $rolesPermissionsService)
    {
        $this->rolesPermissionsService = $rolesPermissionsService;
    }
    public static function middleware(): array
    {
        return [

            new Middleware('permission:manage roles', only: ['index']),

        ];
    }

    public function index(): \Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
    {
        $roles = $this->rolesPermissionsService->getRoles();
        $permissions = $this->rolesPermissionsService->getPermissions();
        $users = $this->rolesPermissionsService->getUsers();

        return view('roles-permissions.index', compact(
            'roles',
            'permissions',
            'users',
        ));
    }

    public function storeRole(Request $request): \Illuminate\Http\RedirectResponse
    {
        $response = $this->rolesPermissionsService->createRole($request);
        if($response){
            return redirect()->route('roles-permissions.index')->with('success', 'Role created successfully.');
        }
        return redirect()->route('roles-permissions.index')->with('error', 'Not able to create Role.');

    }

    public function destroyRole(Role $role): \Illuminate\Http\RedirectResponse
    {
        $response = $this->rolesPermissionsService->deleteRole($role);
        if($response){
            return redirect()->route('roles-permissions.index')->with('success', 'Role deleted successfully.');
        }
        return redirect()->route('roles-permissions.index')->with('error', 'Not able to delete Role.');
    }

    public function storePermission(Request $request): \Illuminate\Http\RedirectResponse
    {
        $response = $this->rolesPermissionsService->createPermission($request);
        if($response){
            return redirect()->route('roles-permissions.index')->with('success', 'Permission created successfully.');
        }
        return redirect()->route('roles-permissions.index') ->with('error', 'Not able to create Permission.');
    }

    public function destroyPermission(Permission $permission): \Illuminate\Http\RedirectResponse
    {
        $response = $this->rolesPermissionsService->deletePermission($permission);
        if($response){
            return redirect()->route('roles-permissions.index')->with('success', 'Permission deleted successfully.');
        }
        return redirect()->route('roles-permissions.index')->with('error', 'Not able to delete Permission.');
    }

    public function assignPermissions(Request $request, Role $role): \Illuminate\Http\RedirectResponse
    {
        $response = $this->rolesPermissionsService->assignPermissions($request, $role);

        if($response){
            return redirect()->route('roles-permissions.index')->with('success', "Permission assigned successfully for {$role->name}.");
        }
        return redirect()->route('roles-permissions.index')->with('error', "Not able to assign Permission for {$role->name}.");
    }

    public function assignRoles(Request $request, User $user): \Illuminate\Http\RedirectResponse
    {
        $response = $this->rolesPermissionsService->assignRoles($request, $user);
        if($response){
            return redirect()->route('roles-permissions.index')->with('success', "Roles updated for {$user->name}.");
        }
        return redirect()->route('roles-permissions.index')->with('error', "Not able to assign Role for {$user->name}.");

    }


}
