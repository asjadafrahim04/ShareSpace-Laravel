<x-app-layout>
<div class="max-w-2xl mx-auto py-10 px-4">

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-6 py-4 rounded-xl mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-6 py-4 rounded-xl mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Create Post -->
    <div class="bg-white rounded-2xl shadow-2xl p-8 mb-12">
        <form method="POST" action="{{ route('posts.store') }}" enctype="multipart/form-data">
            @csrf
            <textarea name="body" rows="4" class="w-full border-2 rounded-xl p-5 text-lg focus:ring-4 focus:ring-purple-300" 
                      placeholder="What's on your mind, {{ auth()->user()->name }}?"></textarea>
            <div class="mt-6 flex justify-between items-center">
                <input type="file" name="image" accept="image/*" class="text-gray-600">
                <button class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-10 py-4 rounded-xl font-bold text-xl hover:shadow-2xl transition transform hover:scale-105">
                    Post Now
                </button>
            </div>
        </form>
    </div>

    <!-- Posts Feed -->
    @forelse($posts as $post)
        <div class="bg-white rounded-2xl shadow-2xl overflow-hidden mb-10 border">
            <div class="p-6 border-b flex justify-between items-center">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-full"></div>
                    <div>
                        <h3 class="font-bold text-xl">{{ $post->user->name }}</h3>
                        <p class="text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @if($post->isPinnedByUser())
                    <span class="bg-yellow-100 text-yellow-800 px-4 py-2 rounded-full font-bold">PINNED</span>
                @endif
            </div>

            @if($post->image)
                <img src="{{ asset('storage/'.$post->image) }}" class="w-full object-cover max-h-96">
            @endif

            <div class="p-6">
                <p class="text-lg leading-relaxed">{{ $post->body }}</p>
            </div>

            <div class="px-6 pb-4 flex flex-wrap gap-6 text-lg">
                <form method="POST" action="{{ route('posts.like', $post) }}">@csrf
                    <button class="{{ $post->isLikedByUser() ? 'text-red-600' : 'text-gray-600' }} font-bold">
                        {{ $post->likes->count() }} Like
                    </button>
                </form>

                <form method="POST" action="{{ route('posts.save', $post) }}">@csrf
                    <button class="text-green-600 font-bold">
                        {{ $post->isSavedByUser() ? 'Saved' : 'Save' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('posts.pin', $post) }}">@csrf
                    <button class="font-bold {{ $post->isPinnedByUser() ? 'text-yellow-700' : 'text-gray-600' }}">
                        {{ $post->isPinnedByUser() ? 'Unpin' : 'Pin' }}
                    </button>
                </form>

                <!-- DELETE  -->
                @if($post->user_id == auth()->id())
                    <form method="POST" action="{{ route('posts.delete', $post->id) }}" class="inline">
                        @csrf
                        <button type="submit"
                                onclick="return confirm('Delete this post permanently?')"
                                class="text-red-600 font-bold">
                            Delete
                        </button>
                    </form>
                @endif
            </div>

            <!-- Comments -->
            <div class="border-t bg-gray-50 px-6 py-6">
                <form method="POST" action="{{ route('comments.store', $post) }}" class="mb-5">
                    @csrf
                    <div class="flex gap-3">
                        <input name="body" placeholder="Add a comment..." class="flex-1 border rounded-lg px-5 py-3" required>
                        <button class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-8 py-3 rounded-lg font-bold">
                            Send
                        </button>
                    </div>
                </form>

                @foreach($post->comments as $comment)
                    <div class="py-2">
                        <strong class="text-indigo-600">{{ $comment->user->name }}:</strong>
                        {{ $comment->body }}
                    </div>
                @endforeach
            </div>
        </div>
    @empty
        <p class="text-center text-3xl text-gray-400 mt-20">No posts yet — be the first!</p>
    @endforelse
</div>
</x-app-layout>