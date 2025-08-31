@extends('layouts.guest')

@section('content')
<br />
    <div class="container mx-auto px-4 grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- Sidebar for Categories & Search -->
        <aside class="md:col-span-1 bg-white p-6 rounded-lg shadow-lg h-fit sticky top-8">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">Search & Filter</h3>

            <form action="{{ route('articles.index') }}" method="GET" class="mb-6">
                <label for="search" class="block text-gray-700 text-sm font-bold mb-2">Search Articles:</label>
                <div class="flex">
                    <input type="text" name="search" id="search" placeholder="Search by title or content..." value="{{ request('search') }}"
                           class="shadow appearance-none border rounded-l-md w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    <button type="submit" class="bg-yellow-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded-r-md transition duration-200">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </form>

            <h3 class="text-2xl font-bold text-gray-800 mb-4">Categories</h3>
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('articles.index') }}" class="block px-4 py-2 rounded-md {{ !request('category') ? 'bg-yellow-500 text-white' : 'text-gray-700 hover:bg-yellow-100' }} transition duration-200">All Articles</a>
                </li>
                @foreach ($categories as $category)
                    <li>
                        <a href="{{ route('articles.index', ['category' => $category->slug, 'search' => request('search')]) }}"
                           class="block px-4 py-2 rounded-md {{ request('category') == $category->slug ? 'bg-indigo-500 text-white' : 'text-gray-700 hover:bg-gray-100' }} transition duration-200">
                            {{ $category->name }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </aside>

        <!-- Main Article List -->
        <div class="md:col-span-3">
            <h1 class="text-4xl font-extrabold text-gray-900 mb-8">
                @if (request('category'))
                    Articles in "{{ \App\Models\Category::where('slug', request('category'))->first()->name ?? 'Category' }}"
                @elseif (request('search'))
                    Search Results for "{{ request('search') }}"
                @else
                    All Articles
                @endif
            </h1>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @forelse ($articles as $article)
                    <div class="bg-white rounded-lg shadow-lg overflow-hidden transform hover:scale-105 transition-transform duration-300">
                        <img src="{{ Storage::url($article->image ?? 'https://placehold.co/800x400/cccccc/333333?text=Article') }}" alt="{{ $article->title }}" class="w-full h-48 object-cover">
                        <div class="p-6">
                            <span class="text-sm font-semibold text-yellow-600 uppercase">{{ $article->category->name }}</span>
                            <h3 class="text-xl font-bold text-gray-900 mt-2 mb-3 leading-tight">
                                <a href="{{ route('articles.show', $article->slug) }}" class="hover:text-yellow-500 transition duration-200">{{ $article->title }}</a>
                            </h3>
                            <p class="text-gray-600 text-sm mb-4">{{ Str::limit($article->excerpt, 100) }}</p>
                            <div class="flex items-center text-sm text-gray-500">
                                <i class="fas fa-user-circle mr-2"></i> <span>{{ $article->user->name }}</span>
                                <span class="mx-2">|</span>
                                <i class="fas fa-calendar-alt mr-2"></i> <span>{{ $article->published_at->format('M d, Y') }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-3 text-center text-gray-600 text-xl py-10">No articles found matching your criteria.</p>
                @endforelse
            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        </div>
    </div>
@endsection