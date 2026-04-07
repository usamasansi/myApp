<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UpdateUserRoleRequest;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}

    public function index()
    {
        $users = $this->userService->getAllUsersWithRoles();
        $roles = $this->userService->getAllRoles();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function create()
    {
        $roles = $this->userService->getAllRoles();

        // Non-admin users cannot assign admin role
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if ($authUser && !$authUser->hasRole('admin')) {
            $roles = $roles->where('name', '!=', 'admin');
        }

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        // Prevent non-admin users from creating admin accounts
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if ($authUser && !$authUser->hasRole('admin') && in_array('admin', $data['roles'] ?? [])) {
            return back()->withErrors(['roles' => 'You cannot assign admin role.'])->withInput();
        }

        $this->userService->create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->userService->getAllRoles()
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        // Prevent non-admin users from escalating privileges
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if ($authUser && !$authUser->hasRole('admin') && isset($data['roles'])) {
            if (in_array('admin', $data['roles'])) {
                return back()->withErrors(['roles' => 'You cannot assign admin role.'])->withInput();
            }
        }

        $this->userService->update($user, $data);

        return redirect()
            ->route('users.index')
            ->with('success', 'User updated successfully.');
    }

    public function updateRoles(UpdateUserRoleRequest $request, User $user)
    {
        $this->authorize('manageRoles', $user);

        $roles = $request->validated()['roles'];

        // Prevent non-admin users from assigning admin role
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if ($authUser && !$authUser->hasRole('admin') && in_array('admin', $roles)) {
            return back()->withErrors(['roles' => 'You cannot assign admin role.'])->withInput();
        }

        $this->userService->updateRoles($user, $roles);

        return back()->with('success', 'Roles updated successfully.');
    }

    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        // Prevent deleting self
        if (Auth::id() === $user->id) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }

        $this->userService->delete($user);

        return back()->with('success', 'User deleted successfully.');
    }
}
