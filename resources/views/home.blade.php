@extends('layouts.guest')

@section('content')

  <header class="relative bg-gray-800 text-white overflow-hidden py-24 sm:py-32">
        <div class="absolute inset-0">
            <img src="{{ asset('storage/bg.jpg') }}" alt="Railroad background" class="w-full h-full object-cover opacity-50">
            <div class="absolute inset-0 bg-gray-900 opacity-60"></div>
        </div>
        
        <div class="relative container mx-auto px-4 z-10 text-center">
            <h1 class="text-4xl sm:text-6xl font-extrabold tracking-tight leading-tight">
                Welcome to Railhead News
            </h1>
            <p class="mt-4 text-lg sm:text-xl text-gray-300 max-w-2xl mx-auto">
                Your premier source for the latest news and updates on Train Sim World and Train Simulator Classic.
            </p>
            <div class="mt-8">
                <a href="{{ route('articles.index') }}" class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-8 rounded-full transition duration-300 transform hover:scale-105 shadow-lg">
                    Read the Latest Articles
                </a>
            </div>
        </div>
    </header>

     <section class="py-16 bg-white">
        <div class="container mx-auto px-4 max-w-4xl">
            <div class="flex flex-col md:flex-row items-center">
                <div class="md:w-1/2 md:pr-8 mb-8 md:mb-0 text-center md:text-left">
                    <h2 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">
                        About Railhead News
                    </h2>
                    <p class="text-gray-600 leading-relaxed text-lg">
                        We are a dedicated community of train simulator enthusiasts, providing in-depth news, reviews, and guides for Train Sim World (TSW) and Train Simulator Classic (TSC). Our goal is to be the central hub for fans to stay informed about new releases, updates, and community events.
                    </p>
                    <p class="text-gray-600 leading-relaxed text-lg mt-4">
                        Our team of passionate writers and gamers works hard to bring you the most accurate and timely information. Whether you're a long-time player or just getting started, Railhead News is your go-to source for all things rail simulation.
                    </p>
                </div>
                <div class="md:w-1/2 flex justify-center">
                    <img src="{{ asset('storage/about.jpg') }}" alt="About Us" class="rounded-lg shadow-xl">
                </div>
            </div>
        </div>
    </section>

    @if ($featuredArticles->isNotEmpty())
        @php
            $mainFeatured = $featuredArticles->shift();
        @endphp
        <section class="mb-16">
            <div class="container mx-auto px-4">
                <div class="relative bg-white rounded-xl shadow-2xl overflow-hidden transform transition-all duration-300 hover:shadow-3xl">
                    <img src="{{ Storage::url($mainFeatured->image ?? 'https://placehold.co/1200x600/cccccc/333333?text=Featured+Article') }}" alt="{{ $mainFeatured->title }}" class="w-full h-96 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-gray-900 to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-8 text-white">
                        <span class="inline-block bg-yellow-100 text-yellow-800  text-xs font-semibold uppercase px-3 py-1 rounded-full tracking-wide">{{ $mainFeatured->category->name }}</span>
                        <h2 class="mt-4 text-3xl sm:text-4xl font-extrabold leading-tight">
                            <a href="{{ route('articles.show', $mainFeatured->slug) }}" class="hover:text-indigo-200 transition duration-200">{{ $mainFeatured->title }}</a>
                        </h2>
                        <p class="text-sm mt-2 opacity-80">{{ Str::limit($mainFeatured->excerpt, 150) }}</p>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if ($featuredArticles->isNotEmpty())
        <section class="mb-16">
            <div class="container mx-auto px-4">
                <h2 class="text-3xl font-bold text-gray-900 mb-6 border-b-2 pb-2">More Featured News</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($featuredArticles as $article)
                        <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                            <a href="{{ route('articles.show', $article->slug) }}">
                                <img src="{{ Storage::url($article->image ?? 'https://placehold.co/800x400/cccccc/333333?text=Featured+Article') }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                            </a>
                            <div class="p-6">
                                <span class="text-xs font-semibold text-indigo-600 uppercase">{{ $article->category->name }}</span>
                                <h3 class="text-xl font-bold text-gray-900 mt-2 mb-2 leading-tight">
                                    <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-indigo-700 transition duration-200">{{ $article->title }}</a>
                                </h3>
                                <p class="text-gray-600 text-sm mt-1">{{ Str::limit($article->excerpt, 100) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="mb-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 border-b-2 pb-2">Latest Articles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($latestArticles as $article)
                    <div class="bg-white rounded-xl shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                        <a href="{{ route('articles.show', $article->slug) }}">
                            <img src="{{ Storage::url($article->image ?? 'https://placehold.co/800x400/cccccc/333333?text=Latest+Article') }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                        </a>
                        <div class="p-6">
                            <span class="text-xs font-semibold text-yellow-500 uppercase">{{ $article->category->name }}</span>
                            <h3 class="text-xl font-bold text-gray-900 mt-2 mb-2 leading-tight">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-yellow-500 transition duration-200">{{ $article->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm mt-1">{{ Str::limit($article->excerpt, 100) }}</p>
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-gray-600">No latest articles available yet.</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="mb-16">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 mb-6 text-center">Browse Categories</h2>
            <div class="flex flex-wrap justify-center gap-4">
                @forelse ($categories as $category)
                    <a href="{{ route('categories.show', $category->slug) }}" class="bg-gray-200 text-gray-800 text-lg font-semibold px-6 py-3 rounded-full hover:bg-gray-300 transition duration-200 shadow-md transform hover:scale-105">
                        {{ $category->name }}
                    </a>
                @empty
                    <p class="text-center text-gray-600">No categories available.</p>
                @endforelse
            </div>
        </div>
    </section>
<x-signup-modal />

<script>
    document.addEventListener('DOMContentLoaded', () => {
        // Only show the popup if the user hasn't seen it before
        const hasSeenPopup = localStorage.getItem('seenSignupPopup');

        if (!hasSeenPopup) {
            setTimeout(() => {
                // Dispatch a custom event to open the modal
                window.dispatchEvent(new CustomEvent('modal-open'));

                // Mark the popup as seen in localStorage
                localStorage.setItem('seenSignupPopup', 'true');
            }, 5000); // Show popup after 5 seconds
        }
    });
</script>


@endsection