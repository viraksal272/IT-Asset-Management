@extends('layouts.app')

@section('title', $asset->asset_tag)

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <a href="{{ route('assets.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">&larr; Back to assets</a>
            <h1 class="mt-2 flex flex-wrap items-center gap-3 text-2xl font-bold text-slate-900">
                {{ $asset->asset_tag }}
                @include('partials.status-badge', ['status' => $asset->status])
            </h1>
            <p class="text-sm text-slate-500">{{ $asset->model_name }}</p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('assets.edit', $asset) }}" class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Edit Asset</a>
            <form method="POST" action="{{ route('assets.destroy', $asset) }}"
                  data-confirm="Delete {{ $asset->asset_tag }}? Its assignment history will also be removed.">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-red-700 transition">Delete</button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Photo panel. --}}
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5">
            @if ($asset->photo)
                <img src="{{ asset('storage/'.$asset->photo) }}" alt="Photo of {{ $asset->asset_tag }}"
                     class="w-full h-56 rounded-lg object-cover border border-slate-200">
            @else
                <div class="w-full h-56 rounded-lg bg-slate-100 border border-dashed border-slate-300 flex items-center justify-center text-sm text-slate-400">
                    No photo uploaded
                </div>
            @endif

            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Condition</dt>
                    <dd>@include('partials.condition-badge', ['condition' => $asset->condition])</dd>
                </div>
                <div class="flex justify-between gap-3">
                    <dt class="text-slate-500">Serial number</dt>
                    <dd class="font-mono text-xs font-semibold text-slate-800">{{ $asset->serial_number }}</dd>
                </div>
            </dl>
        </div>

        {{-- Hardware specification panel. --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 p-6">
            <h2 class="font-semibold text-slate-900 mb-4">Hardware Specifications</h2>

            <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Category</dt>
                    <dd class="mt-1 text-slate-800">{{ $asset->category?->name ?? '—' }}
                        @if ($asset->category)
                            <span class="text-xs text-slate-400">({{ $asset->category->expected_lifespan_months }} month lifespan)</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Supplier</dt>
                    <dd class="mt-1 text-slate-800">{{ $asset->supplier?->company_name ?? '—' }}
                        @if ($asset->supplier)
                            <span class="text-xs text-slate-400">{{ $asset->supplier->contact_person }} &middot; {{ $asset->supplier->phone }}</span>
                        @endif
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Purchase Cost</dt>
                    <dd class="mt-1 text-slate-800">${{ number_format((float) $asset->purchase_cost, 2) }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Purchase Date</dt>
                    <dd class="mt-1 text-slate-800">{{ $asset->purchase_date?->format('F j, Y') ?? '—' }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Registered</dt>
                    <dd class="mt-1 text-slate-800">{{ $asset->created_at?->format('F j, Y g:i A') }}</dd>
                </div>

                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500">Last Updated</dt>
                    <dd class="mt-1 text-slate-800">{{ $asset->updated_at?->format('F j, Y g:i A') }}</dd>
                </div>
            </dl>
        </div>
    </div>

    {{-- Complete checkout/return history for this asset, newest first. --}}
    <div class="mt-6 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-4 border-b border-slate-200">
            <h2 class="font-semibold text-slate-900">Assignment History</h2>
            <p class="text-xs text-slate-500">{{ $asset->assignments->count() }} recorded transaction{{ $asset->assignments->count() === 1 ? '' : 's' }}.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Employee</th>
                        <th class="px-5 py-3">Department</th>
                        <th class="px-5 py-3">Assigned</th>
                        <th class="px-5 py-3">Returned</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Notes</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($asset->assignments->sortByDesc('assigned_date') as $assignment)
                        <tr class="hover:bg-slate-50">
                            <td class="px-5 py-3 font-medium text-slate-800">{{ $assignment->employee_name }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $assignment->department?->name ?? '—' }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $assignment->assigned_date?->format('M j, Y') }}</td>
                            <td class="px-5 py-3 text-slate-600">{{ $assignment->return_date?->format('M j, Y') ?? '—' }}</td>
                            <td class="px-5 py-3">@include('partials.status-badge', ['status' => $assignment->status])</td>
                            <td class="px-5 py-3 text-slate-500">{{ $assignment->notes ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-10 text-center text-slate-500">This asset has never been checked out.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
