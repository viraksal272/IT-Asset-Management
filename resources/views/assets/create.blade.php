@extends('layouts.app')

@section('title', 'Register Asset')

@section('content')
    <div class="mb-6">
        <a href="{{ route('assets.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">&larr; Back to assets</a>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Register Hardware Asset</h1>
        <p class="text-sm text-slate-500">Add a new device to the IT inventory.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        {{-- multipart/form-data is required for the photo upload. --}}
        <form method="POST" action="{{ route('assets.store') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @include('assets._form', ['asset' => null])

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
                    Save Asset
                </button>
                <a href="{{ route('assets.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</a>
            </div>
        </form>
    </div>
@endsection
