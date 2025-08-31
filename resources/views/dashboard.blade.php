@extends('layouts.guest')

@section('content')
<div class="bg-gray-100 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-7xl mx-auto">
        <div class="text-center mb-12">
            <h1 class="text-4xl font-extrabold text-gray-900 leading-tight">{{ __("Welcome back, ") }}<span class="text-yellow-500">{{ $user->name }}!</span></h1>
            <p class="mt-2 text-lg text-gray-600">{{ __("Here's a quick overview of your progress.") }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-8">
                <div class="bg-white rounded-xl shadow-xl p-6 md:p-8 transform transition-all duration-300 hover:scale-105">
                    <div class="flex items-center space-x-4">
                        <div class="p-4 rounded-full bg-yellow-100 text-yellow-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.381-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-4xl font-extrabold text-gray-900">{{ number_format($user->points) }}</p>
                            <p class="text-sm text-gray-500 uppercase tracking-wider font-semibold mt-1">Total Points</p>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-xl p-6 md:p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Your Badges</h2>
                    <hr class="border-t border-gray-200 mb-6" />
                    @if ($user->badges->isEmpty())
                        <p class="text-gray-600 italic text-center">You haven't earned any badges yet. Start earning points by commenting on articles!</p>
                    @else
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-6">
                            @foreach ($user->badges as $badge)
                                <div class="flex flex-col items-center justify-center text-center p-2 rounded-lg transition-transform transform hover:scale-110">
                                    <img src="{{ asset('storage/' . $badge->image_path) }}" alt="{{ $badge->name }}" class="h-20 w-20 mb-2">
                                    <span class="text-sm font-medium text-gray-700">{{ $badge->name }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-1 space-y-6">
                <div class="bg-white rounded-xl shadow-xl p-6 md:p-8">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">Quick Actions</h2>
                    <hr class="border-t border-gray-200 mb-6" />
                    <div class="flex flex-col space-y-4">
                        <a href="/profile" class="bg-yellow-600 hover:bg-yellow-500 text-white font-bold py-4 px-6 rounded-xl transition duration-300 text-center shadow-lg transform hover:-translate-y-1">
                            Edit Profile
                        </a>
                        <a href="/badges" class="bg-green-500 hover:bg-green-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 text-center shadow-lg transform hover:-translate-y-1">
                            Go to Badge Store
                        </a>
                        <a href="{{ route('articles.index') }}" class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-4 px-6 rounded-xl transition duration-300 text-center shadow-lg transform hover:-translate-y-1">
                            Read Articles
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection