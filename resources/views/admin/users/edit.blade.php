<div>
    <h2 class="text-lg font-semibold mb-4">Edit User</h2>

    <form id="userForm" action="{{ route('users.update', $user->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ $user->name }}"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ $user->email }}"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">New Password <span class="text-gray-400 text-xs">(leave blank to keep)</span></label>
            <input type="password" name="password"
                class="border p-2 w-full rounded focus:ring focus:ring-blue-200" placeholder="New password">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Role</label>
            <select name="role" class="border p-2 w-full rounded">
                @foreach($roles as $role)
                    <option value="{{ $role->name }}"
                        {{ $user->roles->first()?->name === $role->name ? 'selected' : '' }}>
                        {{ ucfirst($role->name) }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-2">Permissions</label>
            <div class="grid grid-cols-2 gap-2">
                @foreach($permissions as $permission)
                    <label class="flex items-center gap-2 bg-gray-50 px-2 py-1 rounded">
                        <input type="checkbox" name="permissions[]" value="{{ $permission->name }}"
                            {{ $user->hasPermissionTo($permission->name) ? 'checked' : '' }}>
                        <span class="text-sm">{{ $permission->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <button type="button" id="closeModal"
                class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Cancel</button>
            <button type="submit"
                class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update User</button>
        </div>
    </form>
</div>
