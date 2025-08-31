@extends('admin.layouts.app')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Admin Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Total Articles</h2>
            <p class="text-4xl font-bold text-indigo-600">{{ \App\Models\Article::count() }}</p>
            <a href="{{ route('admin.articles.index') }}" class="mt-4 inline-block bg-indigo-500 hover:bg-indigo-600 text-white font-bold py-2 px-4 rounded-md transition duration-200">View Articles</a>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Total Categories</h2>
            <p class="text-4xl font-bold text-green-600">{{ \App\Models\Category::count() }}</p>
            <a href="{{ route('admin.categories.index') }}" class="mt-4 inline-block bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded-md transition duration-200">View Categories</a>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <h2 class="text-xl font-semibold text-gray-700 mb-2">Admin Users</h2>
            <p class="text-4xl font-bold text-red-600">{{ \App\Models\User::where('is_admin', true)->count() }}</p>
            <a href="#" class="mt-4 inline-block bg-red-500 hover:bg-red-600 text-white font-bold py-2 px-4 rounded-md transition duration-200">Manage Users</a>
        </div>
        
    </div>
@endsection