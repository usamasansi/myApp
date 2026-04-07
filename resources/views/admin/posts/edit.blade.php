@extends('admin.layout')

@section('title', 'Edit Post')

@section('content')
<div class="bg-white p-6 rounded shadow-md max-w-lg mx-auto mt-6">
    <h2 class="text-2xl font-bold mb-4">Edit Post</h2>
    <form action="{{ route('posts.update', $post->id) }}" method="POST" class="space-y-4">
        @csrf
        @method('PUT')
        <input type="text" name="title" value="{{ $post->title }}" class="border w-full p-2 rounded" required />
        <textarea name="content" class="border w-full p-2 rounded h-32" required>{{ $post->content }}</textarea>
        <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 transition">Update Post</button>
    </form>
</div>
@endsection
