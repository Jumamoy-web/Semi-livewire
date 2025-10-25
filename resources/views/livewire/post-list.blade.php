<div>
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-2xl font-bold">Posts</h1>
        <a href="{{ route('posts.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Add New</a>
    </div>

    @if (session('message'))
        <div class="bg-green-200 text-green-800 p-2 mb-4 rounded">
            {{ session('message') }}
        </div>
    @endif

    {{-- ✅ Show Edit Form When Editing --}}
    @if ($editingPost)
        <div class="mb-6 bg-gray-100 p-4 rounded shadow">
            <h2 class="text-xl font-semibold mb-4">Edit Post</h2>

            <form wire:submit.prevent="updatePost">
                <div class="mb-4">
                    <label for="title" class="block text-sm font-medium">Title</label>
                    <input type="text" id="title" wire:model="title" class="mt-1 p-2 border rounded w-full" />
                </div>

                <div class="mb-4">
                    <label for="content" class="block text-sm font-medium">Content</label>
                    <textarea id="content" wire:model="content" class="mt-1 p-2 border rounded w-full" rows="4"></textarea>
                </div>

                <div class="mb-4">
                    <label for="author" class="block text-sm font-medium">Author</label>
                    <input type="text" id="author" wire:model="author" class="mt-1 p-2 border rounded w-full" />
                </div>

                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 transition">Save Changes</button>
                    <button type="button" wire:click="cancelEdit" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Cancel</button>
                </div>
            </form>
        </div>
    @endif

    {{-- ✅ Posts Table --}}
    <table class="w-full bg-white shadow rounded border border-gray-300">
        <thead>
            <tr class="bg-gray-200 text-left border-b border-gray-400">
                <th class="p-2 border-r border-gray-300">ID</th>
                <th class="p-2 border-r border-gray-300">Title</th>
                <th class="p-2 border-r border-gray-300">Content</th>
                <th class="p-2 border-r border-gray-300">Author</th>
                <th class="p-2">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($posts as $post)
                <tr class="border-b border-gray-300 hover:bg-gray-50">
                    <td class="p-2 border-r border-gray-300">{{ $post->id }}</td>
                    <td class="p-2 border-r border-gray-300">{{ $post->title }}</td>
                    <td class="p-2 border-r border-gray-300">{{ $post->content }}</td>
                    <td class="p-2 border-r border-gray-300">{{ $post->author }}</td>
                    <td class="p-2">
                        {{-- ✅ Edit Button (Livewire) --}}
                        <button wire:click="edit({{ $post->id }})"
                            class="bg-yellow-500 text-white px-2 py-1 rounded hover:bg-yellow-600 transition mr-2">
                            Edit
                        </button>

                        {{-- ✅ Delete Button --}}
                        <button wire:click="delete({{ $post->id }})"
                            class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600 transition">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-2 text-center">No posts found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
