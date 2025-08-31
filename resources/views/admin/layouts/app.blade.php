<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Admin - Magazine Website</title>
        <!-- Tailwind CSS CDN -->
        <script src="https://cdn.tailwindcss.com"></script>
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
    <body class="font-sans antialiased bg-gray-100 min-h-screen flex flex-col">
        <div class="flex flex-col md:flex-row flex-1">
            <!-- Sidebar -->
            <aside class="w-full md:w-64 bg-gray-800 text-white p-6 md:min-h-screen">
                <div class="flex items-center justify-between md:justify-center">
                    <a href="{{ route('admin.dashboard') }}" class="text-2xl font-bold text-indigo-400">Railheadnews</a>
                    <button class="md:hidden text-white focus:outline-none" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                </div>
                <nav id="sidebarMenu" class="mt-8 md:block hidden">
                    <ul class="space-y-2">
                        <li>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                                <i class="fas fa-tachometer-alt mr-2"></i> Dashboard
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('admin.articles.index') }}" class="flex items-center px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                                <i class="fas fa-newspaper mr-2"></i> Articles
                            </a>
                        </li>
                        <li class="mb-2">
    <a href="{{ route('admin.users.index') }}" class="block p-2 rounded hover:bg-gray-700 transition duration-200">User Management</a>
</li>
                        <li>
                            <a href="{{ route('admin.categories.index') }}" class="flex items-center px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                                <i class="fas fa-tags mr-2"></i> Categories
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="flex items-center px-4 py-2 rounded-md hover:bg-gray-700 transition duration-200">
                                @csrf
                                <button type="submit" class="flex items-center text-white focus:outline-none">
                                    <i class="fas fa-sign-out-alt mr-2"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </nav>
            </aside>

            <!-- Main Content -->
            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Success!</strong>
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif
                @if (session('error'))
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                        <strong class="font-bold">Whoops!</strong>
                        <span class="block sm:inline">There were some problems with your input.</span>
                        <ul class="mt-3 list-disc list-inside">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>

        <script>
            document.getElementById('sidebarToggle').addEventListener('click', function() {
                document.getElementById('sidebarMenu').classList.toggle('hidden');
            });
        </script>
    </body>
</html>