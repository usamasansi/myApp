@extends('admin.layout')

@section('title', 'Create User')

@section('content')
<h2 class="text-2xl font-bold mb-4">Create New User</h2>

<form action="{{ route('users.store') }}" method="POST" class="bg-white shadow-md p-6 rounded space-y-4">
    @csrf
    <div>
        <label class="block mb-1">Name:</label>
        <input type="text" name="name" value="{{ old('name') }}" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="block mb-1">Email:</label>
        <input type="email" name="email" value="{{ old('email') }}" class="border p-2 w-full rounded">
    </div>
    <div>
        <label class="block mb-1">Password:</label>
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
                <input type="checkbox" name="roles[]" value="{{ $role->name }}"> {{ ucfirst($role->name) }}
            </label>
        @endforeach
    </div>
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Create User</button>
</form>
@endsection
