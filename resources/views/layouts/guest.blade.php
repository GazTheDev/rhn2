<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>

        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Railheadnews.net | Train Sim World News & Train Sim Classic News</title>
        <!-- Tailwind CSS CDN -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <!-- FontAwesome for icons -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
        <!-- Optional: Inter font -->
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
        <style>
            body {
                font-family: 'Inter', sans-serif;
            }
        </style>

    </head>
    <body class="antialiased bg-gray-50 text-gray-800">
        <header class="bg-white shadow-sm py-4">
            <div class="container mx-auto px-4 flex justify-between items-center">
                <a href="{{ route('home') }}" class="text-3xl font-extrabold text-yellow-500">Railheadnews.net</a>
                <nav class="hidden md:block">
                    <ul class="flex space-x-6">
                        <li><a href="{{ route('home') }}" class="text-lg font-medium text-gray-700 hover:text-yellow-600 transition duration-200">Home</a></li>
                        <li><a href="{{ route('articles.index') }}" class="text-lg font-medium text-gray-700 hover:text-yellow-600 transition duration-200">Articles</a></li>
                        @auth
                            @if (Auth::user()->is_admin)
                                <li><a href="{{ route('admin.dashboard') }}" class="text-lg font-medium text-purple-700 hover:text-purple-600 transition duration-200">Admin</a></li>
                            @endif
                            <li>
                                <form method="POST" action="{{ route('logout') }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-lg font-medium text-red-600 hover:text-red-700 transition duration-200">Logout</button>
                                </form>
                            </li>
                        @else
                            <li><a href="{{ route('login') }}" class="text-lg font-medium text-gray-700 hover:text-yellow-600 transition duration-200">Login</a></li>
                            <li><a href="{{ route('register') }}" class="text-lg font-medium text-gray-700 hhover:text-yellow-600 transition duration-200">Register</a></li>
                        @endauth
                    </ul>
                </nav>
                <button class="md:hidden text-gray-700 text-2xl focus:outline-none" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden bg-white py-2 px-4 shadow-lg">
                <ul class="flex flex-col space-y-2">
                    <li><a href="{{ route('home') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Home</a></li>
                    <li><a href="{{ route('articles.index') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Articles</a></li>
                    @auth
                        @if (Auth::user()->is_admin)
                            <li><a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-purple-700 hover:bg-purple-100 rounded-md">Admin Panel</a></li>
                        @endif
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full text-left px-4 py-2 text-red-600 hover:bg-red-100 rounded-md">Logout</button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('login') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Login</a></li>
                        <li><a href="{{ route('register') }}" class="block px-4 py-2 text-gray-700 hover:bg-gray-100 rounded-md">Register</a></li>
                    @endauth
                </ul>
            </div>
        </header>

        <main class="flex-1 ">
            @yield('content')
        </main>

        <footer class="bg-gray-800 text-white py-6">
            <div class="container mx-auto px-4 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Railheadnews.net | All rights reserved.</p>
                <div class="mt-2 flex justify-center space-x-4">
                    <a href="#" class="hover:text-white transition duration-200"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="hover:text-white transition duration-200"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="hover:text-white transition duration-200"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </footer>

        <script>
            document.getElementById('mobileMenuToggle').addEventListener('click', function() {
                document.getElementById('mobileMenu').classList.toggle('hidden');
            });
        </script>
        <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.10.5/dist/cdn.min.js"></script>
<x-cookie-consent />

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.10.5/dist/cdn.min.js"></script>
    </body>
</html>