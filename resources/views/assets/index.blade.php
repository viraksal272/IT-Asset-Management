@extends('layouts.app')

@section('title', 'Hardware Assets')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Hardware Assets</h1>
            <p class="text-sm text-slate-500">{{ $assets->total() }} asset{{ $assets->total() === 1 ? '' : 's' }} in the register.</p>
        </div>
        <a href="{{ route('assets.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
            + Register Asset
        </a>
    </div>

    {{-- GET filter bar: search text plus category and status dropdowns. --}}
    <form method="GET" action="{{ route('assets.index') }}" class="bg-white rounded-xl shadow-sm border border-slate-200 p-4 mb-5">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
            <div class="md:col-span-5">
                <label for="search" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Search</label>
                <input type="text" name="search" id="search" value="{{ request('search') }}"
                       placeholder="Asset tag, serial number or model"
                       class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
            </div>

            <div class="md:col-span-3">
                <label for="category_id" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Category</label>
                <select name="category_id" id="category_id"
                        class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All categories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <label for="status" class="block text-xs font-semibold uppercase tracking-wide text-slate-500 mb-1">Status</label>
                <select name="status" id="status"
                        class="block w-full rounded-lg border border-slate-300 px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Asset::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2 flex items-end gap-2">
                <button type="submit" class="rounded-lg bg-slate-900 px-3 py-2 text-sm font-semibold text-white hover:bg-slate-700 transition">Filter</button>
                <a href="{{ route('assets.index') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-semibold text-slate-600 hover:bg-slate-50 transition">Reset</a>
            </div>
        </div>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Photo</th>
                        <th class="px-4 py-3">Asset / Serial</th>
                        <th class="px-4 py-3">Model</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3">Supplier</th>
                        <th class="px-4 py-3">Cost</th>
                        <th class="px-4 py-3">Condition</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assets as $asset)
                        <tr class="hover:bg-slate-50 align-middle">
                            <td class="px-4 py-3">
                                @if ($asset->photo)
                                    <img src="{{ asset('storage/'.$asset->photo) }}" alt="{{ $asset->asset_tag }}"
                                         class="h-11 w-11 rounded-lg object-cover border border-slate-200">
                                @else
                                    <div class="h-11 w-11 rounded-lg bg-slate-100 border border-slate-200 flex items-center justify-center text-[10px] font-semibold text-slate-400">N/A</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('assets.show', $asset) }}" class="font-mono text-xs font-bold text-slate-900 hover:text-indigo-600">{{ $asset->asset_tag }}</a>
                                <div class="text-xs text-slate-500">{{ $asset->serial_number }}</div>
                            </td>
                            <td class="px-4 py-3 text-slate-700">{{ $asset->model_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $asset->category?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $asset->supplier?->company_name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-700">${{ number_format((float) $asset->purchase_cost, 2) }}</td>
                            <td class="px-4 py-3">@include('partials.condition-badge', ['condition' => $asset->condition])</td>
                            <td class="px-4 py-3">@include('partials.status-badge', ['status' => $asset->status])</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('assets.show', $asset) }}" class="inline-flex items-center rounded-md border border-slate-300 bg-slate-100 px-2.5 py-1.5 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-200 hover:text-slate-900 transition">View</a>
                                    <a href="{{ route('assets.edit', $asset) }}" class="inline-flex items-center rounded-md border border-indigo-300 bg-indigo-100 px-2.5 py-1.5 text-xs font-semibold text-indigo-800 shadow-sm hover:bg-indigo-200 transition">Edit</a>

                                    {{-- DELETE is spoofed from POST and confirmed before submit. --}}
                                    <form method="POST" action="{{ route('assets.destroy', $asset) }}"
                                          data-confirm="Delete {{ $asset->asset_tag }}? Its assignment history will also be removed.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md border border-red-300 bg-red-100 px-2.5 py-1.5 text-xs font-semibold text-red-800 shadow-sm hover:bg-red-200 transition">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center text-slate-500">
                                No assets match the current filters.
                                <a href="{{ route('assets.create') }}" class="font-semibold text-indigo-600">Register one</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($assets->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{-- withQueryString() keeps filters when paging. --}}
                {{ $assets->links() }}
            </div>
        @endif
    </div>
@endsection
