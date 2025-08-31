@extends('layouts.guest')

@section('content')
<div class="flex min-h-screen">
    <div class="hidden lg:flex lg:w-1/2 items-center justify-center">
        <img src="{{ asset('storage/login-bg.jpg') }}" alt="Train Station Illustration" class="w-full h-full object-cover">
    </div>

    <div class="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 bg-gray-100 dark:bg-gray-900">
        <div class="w-full max-w-sm">
            <a href="/">
                <h1 class="text-4xl font-extrabold text-yellow-500 mb-6">RailHeadNews.</h1>
            </a>

            <h2 class="text-3xl font-bold text-gray-900 dark:text-gray-100 mb-2">Welcome Back!</h2>
            <p class="text-gray-600 dark:text-gray-400 mb-8">Sign in to your account to continue.</p>

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 dark:text-green-400">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email address</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-yellow-500 focus:ring focus:ring-yellow-500 focus:ring-opacity-50 transition duration-150 ease-in-out" />
                    @if ($errors->has('email'))
                        <div class="mt-2 text-sm text-red-600">
                            @foreach ($errors->get('email') as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div>
                    <div class="flex items-center justify-between">
                        <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Password</label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-yellow-500 hover:text-yellow-600 underline">
                                Forgot password?
                            </a>
                        @endif
                    </div>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                        class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 shadow-sm focus:border-yellow-500 focus:ring focus:ring-yellow-500 focus:ring-opacity-50 transition duration-150 ease-in-out" />
                    @if ($errors->has('password'))
                        <div class="mt-2 text-sm text-red-600">
                            @foreach ($errors->get('password') as $error)
                                {{ $error }}<br>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input id="remember_me" type="checkbox" name="remember"
                            class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-yellow-500 shadow-sm focus:ring-yellow-500 transition duration-150 ease-in-out" />
                        <label for="remember_me" class="ml-2 block text-sm text-gray-600 dark:text-gray-400">Remember me</label>
                    </div>
                </div>

                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Don't have an account? <a href="{{ route('register') }}" class="text-yellow-500 hover:text-yellow-600 underline">Sign up here</a>.
                    </p>
                    <button type="submit"
                        class="inline-flex items-center px-6 py-3 border border-transparent text-base font-semibold rounded-full shadow-sm text-white bg-yellow-500 hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-yellow-500 transition-all duration-300 transform hover:scale-105">
                        Log in
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

