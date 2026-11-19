@extends('layouts.app')

@section('title', 'Asset Categories')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Asset Categories</h1>
        <p class="text-sm text-slate-500">Hardware types and their expected replacement lifespan.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 h-fit">
            <h2 class="font-semibold text-slate-900 mb-4">Add Category</h2>
            <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="expected_lifespan_months" class="block text-sm font-medium text-slate-700">Expected Lifespan (months)</label>
                    <input type="number" min="1" max="600" name="expected_lifespan_months" id="expected_lifespan_months"
                           value="{{ old('expected_lifespan_months', 36) }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('expected_lifespan_months') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('expected_lifespan_months') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Create Category</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Name</th>
                            <th class="px-5 py-3">Lifespan</th>
                            <th class="px-5 py-3">Assets</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-medium text-slate-800">{{ $category->name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $category->expected_lifespan_months }} months</td>
                                <td class="px-5 py-3 text-slate-600">{{ $category->assets_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    {{-- Cascades to every asset in this category. --}}
                                    <form method="POST" action="{{ route('categories.destroy', $category) }}"
                                          data-confirm="Delete {{ $category->name }}? Its {{ $category->assets_count }} asset(s) and their assignments will also be deleted.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md border border-red-300 bg-red-100 px-2.5 py-1.5 text-xs font-semibold text-red-800 shadow-sm hover:bg-red-200 transition">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">No categories yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
