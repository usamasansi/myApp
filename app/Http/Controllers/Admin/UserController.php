<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Http\Requests\User\UpdateUserRoleRequest;
use App\Services\UserService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function __construct(
        private UserService $userService
    ) {}



    public function index(Request $request)
    {
        if ($request->ajax()) {

            $query = $this->userService->getUsersQuery();

            // 🔍 Filters
            if ($request->filled('name')) {
                $query->where('name', 'like', "%{$request->name}%");
            }

            if ($request->filled('email')) {
                $query->where('email', 'like', "%{$request->email}%");
            }

            if ($request->filled('role')) {
                $query->whereHas('roles', function ($q) use ($request) {
                    $q->where('name', $request->role); // ✅ single role filter
                });
            }

            return DataTables::of($query)

                // ✅ SINGLE ROLE COLUMN
                ->addColumn('role', function ($user) {
                    return optional($user->roles->first())->name ?? '-';
                })

                // ✅ ACTION COLUMN
                ->addColumn('action', function ($user) {
                    /** @var \App\Models\User $authUser */
                    $authUser = Auth::user();
                    $actions = '';

                    if ($authUser->can('user.edit')) {
                        $actions .= '<button data-id="' . $user->id . '"
            class="editUserBtn text-indigo-600 mr-2">Edit</button>';
                    }

                    if ($authUser->can('user.delete')) {
                        $actions .= '<form action="' . route('users.destroy', $user->id) . '"
            method="POST" style="display:inline-block;"
            onsubmit="return confirm(\'Are you sure?\');">'
                            . csrf_field()
                            . method_field('DELETE')
                            . '<button type="submit" class="text-red-600">Delete</button>'
                            . '</form>';
                    }

                    return $actions ?: '-';
                })

                ->rawColumns(['action']) // ✅ role is plain text now

                ->make(true);
        }

        return view('admin.users.index');
    }

    public function create()
    {
        $roles = $this->userService->getAllRoles();

        // Non-admin users cannot assign admin role
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if ($authUser && !$authUser->can('admin')) {
            $roles = $roles->where('name', '!=', 'admin');
        }

        return view('admin.users.create', compact('roles'));
    }

    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();

        $this->userService->create($data);

        if ($request->ajax()) {
            return response()->json(['success' => true]);
        }

        return redirect()->route('users.index')
            ->with('success', 'User created successfully.');
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('admin.users.edit', [
            'user' => $user,
            'roles' => $this->userService->getAllRoles(),
            'permissions' => Permission::all(),
        ]);
    }

    public function update(UpdateUserRequest $request, User $user)
    {
        $this->authorize('update', $user);

        $data = $request->validated();

        // Prevent non-admin users from escalating privileges
        /** @var \App\Models\User|null $authUser */
        $authUser = Auth::user();
        if ($authUser && !$authUser->can('admin') && isset($data['roles'])) {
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
        if ($authUser && !$authUser->can('admin') && in_array('admin', $roles)) {
            return back()->withErrors(['roles' => 'You cannot assign admin role.'])->withInput();
        }

        $this->userService->updateRoles($user, $roles);

        return back()->with('success', 'Roles updated successfully.');
    }

    public function updatePermissions(Request $request, User $user)
{
    $this->authorize('manageRoles', $user); // same policy as updateRoles

    $request->validate([
        'permissions'   => ['nullable', 'array'],
        'permissions.*' => ['string', 'exists:permissions,name'],
    ]);

    $user->syncPermissions($request->permissions ?? []);
    return back()->with('success', 'Permissions updated');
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
