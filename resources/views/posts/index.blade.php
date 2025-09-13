@extends('layouts.app')

@section('content')
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-800">📌 All Posts</h1>
        <a href="{{ route('posts.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 transition">
           ➕ Create New Post
        </a>
    </div>

    @if($posts->count())
        <div class="grid gap-4">
            @foreach($posts as $post)
                <div class="bg-white shadow-md rounded-lg p-5 flex justify-between items-center">
                    <div>
                        <a href="{{ route('posts.show', $post->id) }}" 
                           class="text-xl font-semibold text-blue-600 hover:underline">
                           {{ $post->title }}
                        </a>
                        <p class="text-gray-600 text-sm mt-1">
                            {{ Str::limit($post->content, 100) }}
                        </p>
                    </div>

                    <div class="flex space-x-2">
                        <a href="{{ route('posts.edit', $post->id) }}" 
                           class="bg-yellow-500 text-white px-3 py-1 rounded-lg shadow hover:bg-yellow-600 transition">
                           ✏️ Edit
                        </a>

                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 text-white px-3 py-1 rounded-lg shadow hover:bg-red-700 transition">
                                🗑️ Delete
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="bg-yellow-100 border-l-4 border-yellow-500 text-yellow-700 p-4 rounded">
            <p>No posts found. Create one to get started!</p>
        </div>
    @endif
@endsection
