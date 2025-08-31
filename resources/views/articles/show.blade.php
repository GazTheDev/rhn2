@extends('layouts.guest')

@section('content')
<div class="container mx-auto px-4 py-8 max-w-5xl">
    <article class="bg-white rounded-xl shadow-2xl overflow-hidden mb-12 transform transition-all duration-300 hover:shadow-3xl">
        <div class="relative">
            <img src="{{ Storage::url($article->image ?? 'https://placehold.co/1200x600/cccccc/333333?text=Article+Image') }}" alt="{{ $article->title }}" class="w-full h-96 object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent"></div>
            <div class="absolute bottom-0 left-0 p-8 text-white">
                <span class="inline-block bg-yellow-500 text-white text-xs font-semibold uppercase px-3 py-1 rounded-full tracking-wide">{{ $article->category->name }}</span>
                <h1 class="mt-4 text-4xl sm:text-5xl font-extrabold leading-tight">{{ $article->title }}</h1>
                <div class="flex items-center text-sm mt-2 space-x-4 opacity-80">
                    <div class="flex items-center">
                        <i class="fas fa-user-circle mr-2"></i> <span>{{ $article->user->name }}</span>
                    </div>
                    <div class="flex items-center">
                        <i class="fas fa-calendar-alt mr-2"></i> <span>{{ $article->published_at->format('M d, Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="p-8 md:p-12">
            <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
                {!! $article->body !!}
            </div>
        </div>
    </article>

    @if ($relatedArticles->count() > 0)
        <section class="mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">More from the Blog</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($relatedArticles as $relatedArticle)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                        <a href="{{ route('articles.show', $relatedArticle->slug) }}">
                            <img src="{{ Storage::url($relatedArticle->image ?? 'https://placehold.co/800x400/cccccc/333333?text=Related+Article') }}" alt="{{ $relatedArticle->title }}" class="w-full h-48 object-cover">
                        </a>
                        <div class="p-6">
                            <span class="text-xs font-semibold text-yellow-500 uppercase">{{ $relatedArticle->category->name }}</span>
                            <h3 class="text-xl font-bold text-gray-900 mt-2 mb-2 leading-tight">
                                <a href="{{ route('articles.show', $relatedArticle->slug) }}" class="hover:text-indigo-700 transition duration-200">{{ $relatedArticle->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($relatedArticle->excerpt, 100) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    <section class="max-w-4xl mx-auto mt-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-6 border-b-2 pb-2">Comments ({{ $article->comments->count() }})</h2>

        @forelse ($article->comments as $comment)
            <div class="bg-gray-50 rounded-lg p-6 mb-4 shadow-md border-l-4 border-indigo-600">
                <div class="flex items-center mb-2">
                    <span class="font-bold text-gray-800">{{ $comment->user->name }}</span>

                    <span class="ml-2 px-2 py-1 bg-gray-200 text-gray-700 rounded-full text-xs font-semibold">
                        {{ $comment->user->points }} points
                    </span>

                    <div class="ml-2 flex space-x-1">
                        @foreach ($comment->user->badges as $badge)
                            <img src="{{ asset('storage/' . $badge->image_path) }}" alt="{{ $badge->name }}" class="h-6 w-6 rounded-full">
                        @endforeach
                    </div>
                    
                    <span class="text-sm text-gray-500 ml-auto">· {{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-gray-700 leading-relaxed">{{ $comment->body }}</p>
            </div>
        @empty
            <p class="text-gray-600 italic">No comments yet. Be the first to comment!</p>
        @endforelse
    </section>

    <section class="max-w-4xl mx-auto mt-8">
        <h3 class="text-2xl font-bold text-gray-900 mb-4">Leave a Comment</h3>
        @auth
            <form action="{{ route('comments.store', $article) }}" method="POST" class="bg-white rounded-lg p-8 shadow-md">
                @csrf
                <div class="mb-4">
                    <textarea name="body" id="body" rows="4" class="block w-full border-gray-300 rounded-md shadow-sm focus:border-yellow-500 focus:ring-indigo-500 @error('body') border-red-500 @enderror" placeholder="Write your comment here..." required>{{ old('body') }}</textarea>
                    @error('body')
                        <p class="text-red-500 text-xs italic mt-2">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-6 rounded-md transition duration-200">
                    Post Comment
                </button>
            </form>
        @else
            <p class="text-gray-600">
                You must be <a href="{{ route('login') }}" class="text-indigo-600 hover:underline font-semibold">logged in</a> to post a comment.
            </p>
        @endauth
    </section>
</div>
@endsection