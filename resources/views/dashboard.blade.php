@extends('layouts.app')

@section('title', 'Dashboard Analytics')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Dashboard</h1>
            <p class="text-sm text-slate-500">Live inventory and assignment metrics.</p>
        </div>
        <div class="flex gap-2">
            <a href="{{ route('assets.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
                + New Asset
            </a>
            <a href="{{ route('assignments.create') }}" class="rounded-lg bg-white px-4 py-2 text-sm font-semibold text-slate-700 border border-slate-300 shadow-sm hover:bg-slate-50 transition">
                Check Out Hardware
            </a>
        </div>
    </div>

    {{-- Four KPI cards calculated in DashboardController from live queries. --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Total IT Hardware Assets</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($totalAssets) }}</p>
            <p class="mt-1 text-xs text-slate-400">Every asset in the register</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Deployed Investment</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">${{ number_format((float) $totalDeployedValue, 2) }}</p>
            <p class="mt-1 text-xs text-slate-400">Purchase cost of deployed equipment</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Under Maintenance / Damaged</p>
            <p class="mt-2 text-3xl font-bold text-amber-600">{{ number_format($maintenanceCount) }}</p>
            <p class="mt-1 text-xs text-slate-400">Status set to Repairs or Damaged</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active Assignments</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ number_format($activeAssignments) }}</p>
            <p class="mt-1 text-xs text-slate-400">Checkouts not yet returned</p>
        </div>
    </div>

    {{-- Latest five assets, eager loaded with category and supplier labels. --}}
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-200">
            <div>
                <h2 class="font-semibold text-slate-900">Recent Assets</h2>
                <p class="text-xs text-slate-500">The five most recently registered hardware items.</p>
            </div>
            <a href="{{ route('assets.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">View all &rarr;</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Asset Tag</th>
                        <th class="px-5 py-3">Model</th>
                        <th class="px-5 py-3">Category</th>
                        <th class="px-5 py-3">Supplier</th>
                        <th class="px-5 py-3">Purchased</th>
                        <th class="px-5 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($recentAssets as $asset)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-mono text-xs font-semibold text-slate-900">
                                <a href="{{ route('assets.show', $asset) }}" class="hover:text-indigo-600">{{ $asset->asset_tag }}</a>
                            </td>
                            <td class="px-5 py-3 text-slate-700">{{ $asset->model_name }}</td>
                            {{-- Relationship access, no raw joins. --}}
                            <td class="px-5 py-3 text-slate-600">{{ $asset->category?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $asset->supplier?->company_name ?? '—' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $asset->purchase_date?->format('M j, Y') ?? '—' }}</td>
                            <td class="px-5 py-3">@include('partials.status-badge', ['status' => $asset->status])</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">
                                No assets registered yet. <a href="{{ route('assets.create') }}" class="text-indigo-600 font-semibold">Create the first one</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
