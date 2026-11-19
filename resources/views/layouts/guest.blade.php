<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sign in') &middot; IT Asset Management</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-900 font-sans antialiased text-slate-900 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        {{-- Logout and redirect flashes appear above the form. --}}
        @if (session('success'))
            <div class="mb-4 p-3 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 p-3 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200" role="alert">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
