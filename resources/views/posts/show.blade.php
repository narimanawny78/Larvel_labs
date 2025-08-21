@extends('layouts.app')

@section('title', 'View Post')

@section('content')
<div class="max-w-4xl mx-auto bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-2xl font-semibold text-gray-900 mb-2">{{ $post->title }}</h1>
                <div class="flex items-center space-x-4 text-sm text-gray-600">
                    <div>
                        <span class="font-medium">Created by:</span> {{ $post->creator->name }}
                    </div>
                    <div>
                        <span class="font-medium">Created:</span> {{ $post->created_at->format('F d, Y \a\t g:i A') }}
                    </div>
                    <div>
                        <span class="font-medium">Updated:</span> {{ $post->updated_at->diffForHumans() }}
                    </div>
                </div>
            </div>
            <div class="space-x-2">
                <a href="{{ route('posts.edit', $post) }}"
                   class="inline-flex items-center px-3 py-2 bg-blue-100 text-blue-800 rounded-md text-sm font-medium hover:bg-blue-200">
                    Edit Post
                </a>
                <a href="{{ route('posts.index') }}"
                   class="inline-flex items-center px-3 py-2 bg-gray-100 text-gray-800 rounded-md text-sm font-medium hover:bg-gray-200">
                    Back to All Posts
                </a>
            </div>
        </div>
    </div>

    <div class="p-6">
        <div class="mb-4">
            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                Post ID: {{ $post->id }}
            </span>
        </div>

        <div class="prose max-w-none">
            <div class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $post->content }}</div>
        </div>

        <!-- Carbon Date Examples -->
        <div class="mt-6 pt-6 border-t border-gray-200">
            <h3 class="text-sm font-medium text-gray-900 mb-3">Date Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-600">Created:</span>
                    <div class="font-medium">{{ $post->created_at->format('l, F d, Y') }}</div>
                    <div class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</div>
                </div>
                <div>
                    <span class="text-gray-600">Last Updated:</span>
                    <div class="font-medium">{{ $post->updated_at->format('l, F d, Y') }}</div>
                    <div class="text-xs text-gray-500">{{ $post->updated_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
