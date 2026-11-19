@extends('layouts.guest')

@section('title', 'Sign in')

@section('content')
    <div class="bg-white rounded-2xl shadow-2xl p-8">
        <div class="text-center mb-8">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-xl bg-indigo-100 text-indigo-600 font-bold text-lg">IT</span>
            <h1 class="mt-4 text-2xl font-bold text-slate-900">IT Asset Management</h1>
            <p class="mt-1 text-sm text-slate-500">Sign in to manage hardware and assignments.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            {{-- CSRF token is mandatory on every POST form. --}}
            @csrf

            <div>
                <label for="username" class="block text-sm font-medium text-slate-700">Username</label>
                <input type="text" name="username" id="username" value="{{ old('username') }}"
                       required autofocus autocomplete="username"
                       class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('username') ? 'border-red-400' : 'border-slate-300' }}">
                {{-- old() repopulates the field after a failed attempt. --}}
                @error('username')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                <input type="password" name="password" id="password"
                       required autocomplete="current-password"
                       class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('password') ? 'border-red-400' : 'border-slate-300' }}">
                @error('password')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                Log In
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-400">
            Default demo account: <span class="font-mono">admin</span> / <span class="font-mono">password123</span>
        </p>
    </div>
@endsection
