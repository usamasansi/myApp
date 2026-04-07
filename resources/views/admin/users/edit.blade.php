@extends('admin.layout')

@section('title', 'Edit User')

@section('content')
<h2 class="text-2xl font-bold mb-4">Edit User</h2>

<form action="{{ route('users.update', $user->id) }}" method="POST" class="bg-white shadow-md p-6 rounded space-y-4">
    @csrf
    @method('PUT')
    <div>
        <label class="block mb-1">Name:</label>
        <input type="text" name="name" value="{{ old('name', $user->name) }}" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="block mb-1">Email:</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="block mb-1">Password (leave blank to keep current):</label>
        <input type="password" name="password" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="block mb-1">Confirm Password:</label>
        <input type="password" name="password_confirmation" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="block mb-1">Roles:</label>
        @foreach($roles as $role)
            <label class="inline-block mr-4">
                <input type="checkbox" name="roles[]" value="{{ $role->name }}" {{ $user->hasRole($role->name) ? 'checked' : '' }}>
                {{ ucfirst($role->name) }}
            </label>
        @endforeach
    </div>
    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Update User</button>
</form>
@endsection
