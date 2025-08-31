@extends('layouts.guest')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-4xl font-extrabold text-gray-900 dark:text-gray-100 mb-4">Badge Store</h1>
    <p class="text-xl text-gray-600 dark:text-gray-400 mb-6">
        Your Points: <span class="font-bold text-yellow-500">{{ $user->points }}</span>
    </p>

    @if (session('success'))
        <div class="bg-green-100 text-green-700 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="bg-red-100 text-red-700 p-4 rounded mb-4">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($badges as $badge)
        <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg text-center">
            <img src="{{ asset('storage/' . $badge->image_path) }}" alt="{{ $badge->name }}" class="mx-auto h-24 w-24 mb-4">
            <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $badge->name }}</h2>
            <p class="text-gray-600 dark:text-gray-400 mt-2">Cost: <span class="font-bold text-yellow-500">{{ $badge->cost }}</span> points</p>
            
            @if ($user->badges->contains($badge))
                <span class="mt-4 inline-block bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300 py-2 px-4 rounded-full font-semibold">
                    Owned
                </span>
            @else
                <form action="{{ route('badges.buy', $badge) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-full font-bold transition duration-300">
                        Buy
                    </button>
                </form>
            @endif
        </div>
        @endforeach
    </div>
</div>
@endsection