<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Asset Management System')</title>

    <!-- Load Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased text-gray-900 min-h-screen flex flex-col">

    <!-- Top Navigation Bar -->
    <nav class="bg-slate-800 text-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                
                <!-- Left Side: Brand Logo & Main Links -->
                <div class="flex items-center space-x-8">
                    <!-- Brand Title -->
                    <a href="{{ route('dashboard') }}" class="font-bold text-xl tracking-wide text-indigo-400 hover:text-indigo-300">
                        IT Asset Manager
                    </a>

                    <!-- Navigation Links -->
                    <div class="hidden md:flex space-x-4">
                        <a href="{{ route('dashboard') }}" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-slate-700 transition">
                            Dashboard
                        </a>

                        <!-- CRUD Section Links (Placeholder routes for Step 2) -->
                        <a href="#" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            Assets
                        </a>
                        <a href="#" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            Assignments
                        </a>
                        <a href="#" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            Categories
                        </a>
                        <a href="#" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            Suppliers
                        </a>
                        <a href="#" 
                           class="px-3 py-2 rounded-md text-sm font-medium hover:bg-slate-700 text-slate-300 hover:text-white transition">
                            Departments
                        </a>
                    </div>
                </div>

                <!-- Right Side: User Profile & Secure Logout -->
                <div class="flex items-center space-x-4">
                    @auth
                        <span class="text-sm font-medium text-slate-300">
                            Hi, <strong class="text-white">{{ Auth::user()->username ?? Auth::user()->name }}</strong>
                        </span>

                        <!-- Secure Logout Form (Step 1 Requirement) -->
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-2 rounded-md transition shadow">
                                Logout
                            </button>
                        </form>
                    @endauth
                </div>

            </div>
        </div>
    </nav>

    <!-- Global Flash Notification Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if(session('success'))
            <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200 shadow-sm" role="alert">
                <span class="font-bold">Success!</span> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200 shadow-sm" role="alert">
                <span class="font-bold">Error!</span> {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Main Content Body -->
    <main class="grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
        @yield('content')
    </main>

    <!-- App Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 mt-auto text-center text-xs text-gray-500">
        <p>&copy; {{ date('Y') }} IT Asset Management System. Built with Laravel & Tailwind CSS.</p>
    </footer>

</body>
</html>