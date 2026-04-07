@extends('admin.layout')

@section('title', 'Users')

@section('content')
<div class="flex justify-between items-center mb-4">
    <h2 class="text-2xl font-bold">Users List</h2>
    <a href="{{ route('users.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Add New User
    </a>
</div>

<table class="w-full bg-white shadow-md rounded overflow-hidden">
    <thead class="bg-gray-200 text-left">
        <tr>
            <th class="p-2">Name</th>
            <th class="p-2">Email</th>
            <th class="p-2">Roles</th>
            <th class="p-2">Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($users as $user)
        <tr class="border-t hover:bg-gray-50">
            <td class="p-2">{{ $user->name }}</td>
            <td class="p-2">{{ $user->email }}</td>
            <td class="p-2">{{ $user->roles->pluck('name')->join(', ') }}</td>
            <td class="p-2 space-x-2">
                <a href="{{ route('users.edit', $user->id) }}" class="text-green-600 hover:underline">Edit</a>
                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
