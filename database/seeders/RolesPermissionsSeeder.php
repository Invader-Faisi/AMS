<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Attendance
            'mark attendance',
            'view attendance',
            'edit attendance',
            'delete attendance',

            // Tasks
            'assign tasks',
            'view tasks',
            'submit tasks',
            'approve tasks',

            // Leave
            'apply leave',
            'approve leave',
            'view leave',

            // Reports
            'view reports',
            'export reports',

            // User Management
            'manage users',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $admin = Role::create(['name' => 'admin']);
        $admin->givePermissionTo(Permission::all());

        $teacher = Role::create(['name' => 'teacher']);
        $teacher->givePermissionTo([
            'mark attendance',
            'view attendance',
            'assign tasks',
            'view tasks',
            'approve tasks',
            'approve leave',
            'view leave',
            'view reports',
        ]);

        $student = Role::create(['name' => 'student']);
        $student->givePermissionTo([
            'view attendance',
            'submit tasks',
            'view tasks',
            'apply leave',
        ]);

        $hr = Role::create(['name' => 'hr']);
        $hr->givePermissionTo([
            'view attendance',
            'view leave',
            'approve leave',
            'view reports',
            'export reports',
        ]);
    }
}
