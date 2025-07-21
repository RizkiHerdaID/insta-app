<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('InstaApp Feed') }}
            </h2>
            <a href="{{ route('posts.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                + Buat Post Baru
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="space-y-6">
                @forelse ($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6 bg-white border-b border-gray-200">
                            <!-- Post Header -->
                            <div class="flex items-center mb-4">
                                <div class="font-bold text-lg">{{ $post->user->name }}</div>
                            </div>

                            <!-- Post Image -->
                            <a href="{{ route('posts.show', $post) }}">
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="w-full rounded-lg">
                            </a>

                            <!-- Post Actions (Like/Comment) -->
                            <div class="mt-4 flex items-center space-x-4">
                                <!-- Like Button -->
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
                                <a href="{{ route('posts.show', $post) }}" class="text-gray-500">💬 {{ $post->comments->count() }} Komentar</a>
                            </div>

                            <!-- Post Caption -->
                            <div class="mt-2">
                                <span class="font-bold">{{ $post->user->name }}</span>
                                <span>{{ $post->caption }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-gray-500">Belum ada post. Jadilah yang pertama!</p>
                @endforelse

                <div class="mt-6">
                    {{ $posts->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
