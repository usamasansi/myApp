<div>
    <h2 class="text-lg font-semibold mb-4">Create User</h2>

    <form id="userForm" action="{{ route('users.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200" placeholder="Enter name">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200" placeholder="Enter email">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200" placeholder="Enter password">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200" placeholder="Confirm password">
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Role</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach ($roles as $role)
                    <label class="flex items-center gap-2 bg-gray-100 px-2 py-1 rounded">
                        <input type="radio" name="role" value="{{ $role->name }}">
                        <span class="text-sm">{{ ucfirst($role->name) }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Permissions</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach (\Spatie\Permission\Models\Permission::all() as $permission)
                    <label class="flex items-center gap-2 bg-gray-50 px-2 py-1 rounded">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}">
                        <span class="text-sm">{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <button type="button" id="closeModal"
                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
            <button type="submit"
                class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Create User</button>
        </div>
    </form>
</div>
