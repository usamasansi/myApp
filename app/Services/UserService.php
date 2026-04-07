<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class UserService
{
    /**
     * Get all users with their roles
     */
    public function getAllUsersWithRoles()
    {
        return User::with('roles')->paginate(15);
    }

    /**
     * Get all available roles
     */
    public function getAllRoles()
    {
        return Role::all();
    }

    /**
     * Create a new user with roles
     */
    public function create(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        if (!empty($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        return $user;
    }

    /**
     * Update an existing user
     */
    public function update(User $user, array $data): User
    {
        $updateData = [
            'name' => $data['name'] ?? $user->name,
            'email' => $data['email'] ?? $user->email,
        ];

        if (!empty($data['password'])) {
            $updateData['password'] = Hash::make($data['password']);
        }

        $user->update($updateData);

        if (isset($data['roles'])) {
            $user->syncRoles($data['roles']);
        }

        return $user;
    }

    /**
     * Update user roles only
     */
    public function updateRoles(User $user, array $roles): User
    {
        $user->syncRoles($roles);
        return $user;
    }

    /**
     * Delete a user
     */
    public function delete(User $user): bool
    {
        return $user->delete();
    }

    /**
     * Get all permissions
     */
    public function getAllPermissions()
    {
        return Permission::all();
    }

    /**
     * Assign permission to role
     */
    public function givePermissionToRole(Role $role, string $permission): Role
    {
        $role->givePermissionTo($permission);
        return $role;
    }

    /**
     * Revoke permission from role
     */
    public function revokePermissionFromRole(Role $role, string $permission): Role
    {
        $role->revokePermissionTo($permission);
        return $role;
    }
}
