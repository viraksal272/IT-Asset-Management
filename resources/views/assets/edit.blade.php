@extends('layouts.app')

@section('title', 'Edit Asset')

@section('content')
    <div class="mb-6">
        <a href="{{ route('assets.show', $asset) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">&larr; Back to asset</a>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Edit {{ $asset->asset_tag }}</h1>
        <p class="text-sm text-slate-500">Update hardware details, condition or lifecycle status.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        {{-- HTML forms only support POST; @method('PUT') spoofs the verb. --}}
        <form method="POST" action="{{ route('assets.update', $asset) }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            @include('assets._form', ['asset' => $asset])

            <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
                    Update Asset
                </button>
                <a href="{{ route('assets.show', $asset) }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</a>
            </div>
        </form>
    </div>
@endsection
