<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IT Asset Management System')</title>

    {{-- Vite injects the Tailwind build and the application JS bundle. --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased text-slate-900 min-h-screen flex flex-col">

    {{-- Primary navigation. --}}
    <nav class="bg-slate-900 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <div class="flex items-center space-x-8">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 font-bold text-lg tracking-tight text-indigo-400 hover:text-indigo-300">
                        <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-500/15 text-indigo-300">IT</span>
                        Asset Manager
                    </a>

                    {{-- Desktop links. request()->routeIs() paints the active page. --}}
                    <div class="hidden md:flex items-center space-x-1">
                        @php
                            $links = [
                                ['route' => 'dashboard', 'label' => 'Dashboard'],
                                ['route' => 'assets.index', 'label' => 'Assets'],
                                ['route' => 'assignments.index', 'label' => 'Assignments'],
                                ['route' => 'categories.index', 'label' => 'Categories'],
                                ['route' => 'suppliers.index', 'label' => 'Suppliers'],
                                ['route' => 'departments.index', 'label' => 'Departments'],
                            ];
                        @endphp

                        @foreach ($links as $link)
                            @php($active = request()->routeIs($link['route']) || request()->routeIs(str_replace('.index', '.*', $link['route'])))
                            <a href="{{ route($link['route']) }}"
                               class="px-3 py-2 rounded-md text-sm font-medium transition {{ $active ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                {{ $link['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>

                <div class="flex items-center space-x-4">
                    @auth
                        <span class="hidden sm:inline text-sm text-slate-300">
                            Signed in as <strong class="text-white">{{ auth()->user()->username }}</strong>
                        </span>

                        {{-- Logout must be a POST so the CSRF middleware protects it. --}}
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-2 rounded-md transition shadow">
                                Logout
                            </button>
                        </form>
                    @endauth

                    {{-- Mobile menu toggle; app.js does not manage it, the inline script below does. --}}
                    <button type="button" id="mobile-menu-button"
                            class="md:hidden inline-flex items-center justify-center p-2 rounded-md text-slate-300 hover:bg-slate-800 hover:text-white"
                            aria-label="Toggle navigation">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Collapsible mobile navigation. --}}
        <div id="mobile-menu" class="hidden md:hidden border-t border-slate-800 px-4 py-3 space-y-1">
            @foreach (['dashboard' => 'Dashboard', 'assets.index' => 'Assets', 'assignments.index' => 'Assignments', 'categories.index' => 'Categories', 'suppliers.index' => 'Suppliers', 'departments.index' => 'Departments'] as $route => $label)
                <a href="{{ route($route) }}"
                   class="block px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs($route) ? 'bg-indigo-600 text-white' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </nav>

    {{-- Global flash messages written by controller redirects. --}}
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4 w-full">
        @if (session('success'))
            <div class="p-4 text-sm text-green-800 rounded-lg bg-green-50 border border-green-200 shadow-sm" role="alert">
                <span class="font-bold">Success!</span> {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200 shadow-sm" role="alert">
                <span class="font-bold">Error!</span> {{ session('error') }}
            </div>
        @endif

        {{-- Any validation errors that a page does not render inline. --}}
        @if ($errors->any())
            <div class="p-4 text-sm text-red-800 rounded-lg bg-red-50 border border-red-200 shadow-sm" role="alert">
                <p class="font-bold">Please fix the following:</p>
                <ul class="mt-1 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    {{-- Custom confirmation dialog shared by every form carrying a data-confirm message. --}}
    <div id="confirm-dialog" class="hidden fixed inset-0 z-50" role="dialog" aria-modal="true"
         aria-labelledby="confirm-title" aria-describedby="confirm-message">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" data-confirm-cancel></div>

        <div class="fixed inset-0 flex items-center justify-center p-4">
            <div class="relative w-full max-w-md rounded-2xl bg-white p-6 shadow-2xl border border-slate-200">
                <div class="flex items-start gap-4">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-700">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
                        </svg>
                    </span>
                    <div>
                        <h2 id="confirm-title" class="text-lg font-semibold text-slate-900">Are you sure?</h2>
                        <p id="confirm-message" class="mt-1 text-sm text-slate-600"></p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-2">
                    <button type="button" data-confirm-cancel
                            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition">
                        Cancel
                    </button>
                    <button type="button" id="confirm-ok"
                            class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700 transition">
                        Delete
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Page-specific content. --}}
    <main class="grow max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 w-full">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 py-4 mt-auto text-center text-xs text-slate-500">
        &copy; {{ date('Y') }} IT Asset Management System. Built with Laravel &amp; Tailwind CSS.
    </footer>

    <script>
        // Toggle the mobile navigation without pulling in a JS framework.
        document.getElementById('mobile-menu-button')?.addEventListener('click', () => {
            document.getElementById('mobile-menu')?.classList.toggle('hidden');
        });

        // Replace the browser's native confirm() with the shared dialog for any
        // form that carries a data-confirm attribute.
        (() => {
            const dialog = document.getElementById('confirm-dialog');
            if (!dialog) return;

            const message = document.getElementById('confirm-message');
            const okButton = document.getElementById('confirm-ok');
            const cancelButtons = dialog.querySelectorAll('[data-confirm-cancel]');
            let pendingForm = null;

            const close = () => {
                dialog.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
                pendingForm = null;
            };

            document.addEventListener('submit', (event) => {
                const form = event.target;
                if (!(form instanceof HTMLFormElement) || !form.dataset.confirm) return;

                event.preventDefault();
                pendingForm = form;
                message.textContent = form.dataset.confirm;
                dialog.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
                okButton.focus();
            });

            okButton.addEventListener('click', () => {
                const form = pendingForm;
                close();
                // Calling submit() directly skips the submit event, so this cannot loop.
                form?.submit();
            });

            cancelButtons.forEach((button) => button.addEventListener('click', close));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !dialog.classList.contains('hidden')) close();
            });
        })();
    </script>
</body>
</html>
