@extends('admin.layout')

@section('title', 'Create Post')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-lg mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Create New Post</h2>
    <form action="{{ route('posts.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="text" name="title" placeholder="Post Title" class="border w-full p-2 rounded" required />
        <textarea name="content" placeholder="Post Content" class="border w-full p-2 rounded h-32" required></textarea>
        <button type="submit" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">Save Post</button>
    </form>
</div>
@endsection
