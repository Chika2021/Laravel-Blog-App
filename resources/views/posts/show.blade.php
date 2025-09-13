@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg p-8">
    <h1 class="text-3xl font-bold text-gray-800 mb-4">{{ $post->title }}</h1>

    <p class="text-gray-700 mb-6">{{ $post->content }}</p>

    <div class="flex justify-between items-center">
        <a href="{{ route('posts.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded-lg shadow hover:bg-gray-600 transition">
           ⬅ Back to Posts
        </a>

        <a href="{{ route('posts.edit', $post->id) }}" 
           class="bg-yellow-500 text-white px-4 py-2 rounded-lg shadow hover:bg-yellow-600 transition">
           ✏️ Edit
        </a>
    </div>
</div>
@endsection
