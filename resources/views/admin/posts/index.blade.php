@extends('admin.layout')

@section('title', 'Posts')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">Posts</h2>
    <a href="{{ route('posts.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700 transition">Create New Post</a>
</div>

<div class="grid md:grid-cols-2 gap-6">
    @foreach($posts as $post)
    <div class="bg-white p-4 rounded shadow hover:shadow-lg transition">
        <h3 class="text-lg font-bold">{{ $post->title }}</h3>
        <p class="text-gray-600 text-sm">By {{ $post->user->name ?? auth()->user()->name }}</p>
        <p class="mt-2">{{ Str::limit($post->content, 100) }}</p>
        <div class="mt-4 flex space-x-2">
            <a href="{{ route('posts.edit', $post->id) }}" class="text-green-600 hover:underline">Edit</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
