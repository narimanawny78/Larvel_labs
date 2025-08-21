@extends('layouts.app')

@section('title', 'All Posts')

@section('content')
<div class="bg-white shadow rounded-lg">
    <div class="px-6 py-4 border-b border-gray-200">
        <h1 class="text-2xl font-semibold text-gray-900">All Posts</h1>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        ID
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Title
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Creator
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Created At
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Actions
                    </th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($posts as $post)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $post->id }}
                    </td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">
                        <div class="max-w-xs">
                            <div class="font-semibold">{{ $post->title }}</div>
                            <div class="text-gray-600 text-xs mt-1">
                                {{ Str::limit($post->content, 50) }}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ $post->creator->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        <!-- Carbon Formatting -->
                        <div>{{ $post->created_at->format('M d, Y') }}</div>
                        <div class="text-xs text-gray-400">{{ $post->created_at->diffForHumans() }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                        <a href="{{ route('posts.show', $post) }}"
                           class="inline-flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium hover:bg-green-200">
                            View
                        </a>
                        <a href="{{ route('posts.edit', $post) }}"
                           class="inline-flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium hover:bg-blue-200">
                            Edit
                        </a>
                        <!-- Delete Button with Warning -->
                        <button onclick="deletePost({{ $post->id }})"
                                class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 rounded-full text-xs font-medium hover:bg-red-200">
                            Delete
                        </button>

                        <!-- Hidden Delete Form -->
                        <form id="delete-form-{{ $post->id }}"
                              action="{{ route('posts.destroy', $post) }}"
                              method="POST"
                              style="display: none;">
                            @csrf
                            @method('DELETE')
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-gray-500">
                        No posts found. <a href="{{ route('posts.create') }}" class="text-blue-600 hover:text-blue-800">Create your first post</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination Links -->
    <div class="px-6 py-4 border-t border-gray-200">
        {{ $posts->links() }}
    </div>
</div>

<!-- Delete Confirmation Script -->
<script>
function deletePost(postId) {
    if (confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
        document.getElementById('delete-form-' + postId).submit();
    }
}
</script>
@endsection
