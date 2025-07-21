<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detail Post') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <!-- Post Header -->
                    <div class="flex justify-between items-center mb-4">
                        {{-- Post Author --}}
                        <div class="flex items-center">
                            <span class="font-bold">{{ $post->user->name }}</span>
                        </div>
                        @can('update', $post)
                            <a href="{{ route('posts.edit', $post) }}" class="text-blue-500">Edit</a>
                        @endcan
                    </div>

                    <!-- Post Image -->
                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="w-full rounded-lg">

                    <!-- Post Actions (Like/Comment) -->
                    <div class="mt-4 flex items-center space-x-4">
                        @if ($post->likes->contains('user_id', auth()->id()))
                            <form action="{{ route('posts.unlike', $post) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500">❤️ {{ $post->likes->count() }} Suka</button>
                            </form>
                        @else
                            <form action="{{ route('posts.like', $post) }}" method="POST">
                                @csrf
                                <button type="submit" class="text-gray-500">🤍 {{ $post->likes->count() }} Suka</button>
                            </form>
                        @endif
                        <div class="text-gray-500">💬 {{ $post->comments->count() }} Komentar</div>
                    </div>

                    <!-- Post Caption -->
                    <div class="mt-2">
                        <span class="font-bold">{{ $post->user->name }}</span>
                        <br>
                        <span class="text-gray-500">{{ $post->caption }}</span>
                    </div>

                    <!-- Comments Section -->
                    <div class="mt-6">
                        <h3 class="font-bold mb-2">Komentar</h3>
                        <div class="space-y-3">
                            @forelse ($post->comments as $comment)
                                <div class="flex justify-between">
                                    <div>
                                        <span class="font-bold">{{ $comment->user->name }}</span>
                                        <span class="text-gray-500">{{ $comment->body }}</span>
                                    </div>
                                    @can('delete', $comment)
                                        <form action="{{ route('comments.destroy', $comment) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500 text-xs">Hapus</button>
                                        </form>
                                    @endcan
                                </div>
                            @empty
                                <p class="text-gray-500">Belum ada komentar.</p>
                            @endforelse
                        </div>

                        <!-- Add Comment Form -->
                        <form action="{{ route('posts.comments.store', $post) }}" method="POST" class="mt-4">
                            @csrf
                            <div class="flex items-center">
                                <input type="text" name="body" class="w-full border-gray-300 rounded-l-md" placeholder="Tambahkan komentar..." required>
                                <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded-r-md">Kirim</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
