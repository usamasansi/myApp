<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Clear cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define all permissions
        $permissions = [


            // User management permissions
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Role management permissions
            'manage roles',
            'manage permissions',

            'user.view',
            'user.create',
            'user.edit',
            'user.delete',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $editor = Role::firstOrCreate(['name' => 'editor']);
        $viewer = Role::firstOrCreate(['name' => 'viewer']);

        // Assign permissions to roles
        // Admin has all permissions
        $admin->syncPermissions(Permission::all());

        // Editor can view, create, and edit posts, and view users
        $editor->syncPermissions([
            'user.view',
            'user.create',
        ]);

        // Viewer can only view posts and users
        $viewer->syncPermissions([

            'user.view',
        ]);
    }
}
