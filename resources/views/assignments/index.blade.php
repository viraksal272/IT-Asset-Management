@extends('layouts.app')

@section('title', 'Asset Assignments')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Assignments</h1>
            <p class="text-sm text-slate-500">{{ $assignments->total() }} checkout transaction{{ $assignments->total() === 1 ? '' : 's' }} recorded.</p>
        </div>
        <a href="{{ route('assignments.create') }}" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
            + Check Out Asset
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Asset</th>
                        <th class="px-4 py-3">Employee</th>
                        <th class="px-4 py-3">Department</th>
                        <th class="px-4 py-3">Assigned</th>
                        <th class="px-4 py-3">Returned</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($assignments as $assignment)
                        <tr class="hover:bg-slate-50 align-top">
                            <td class="px-4 py-3">
                                @if ($assignment->asset)
                                    <a href="{{ route('assets.show', $assignment->asset) }}" class="font-mono text-xs font-bold text-slate-900 hover:text-indigo-600">{{ $assignment->asset->asset_tag }}</a>
                                    <div class="text-xs text-slate-500">{{ $assignment->asset->model_name }}</div>
                                @else
                                    <span class="text-slate-400">Asset removed</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 font-medium text-slate-800">{{ $assignment->employee_name }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $assignment->department?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $assignment->assigned_date?->format('M j, Y') }}</td>
                            <td class="px-4 py-3 text-slate-600">{{ $assignment->return_date?->format('M j, Y') ?? '—' }}</td>
                            <td class="px-4 py-3">@include('partials.status-badge', ['status' => $assignment->status])</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col items-end gap-2">
                                    @if ($assignment->isActive())
                                        {{-- Inline return form; PUT is spoofed and CSRF protected. --}}
                                        <form method="POST" action="{{ route('assignments.return', $assignment) }}" class="flex items-center gap-2">
                                            @csrf
                                            @method('PUT')
                                            <input type="date" name="return_date"
                                                   value="{{ now()->format('Y-m-d') }}"
                                                   min="{{ $assignment->assigned_date?->format('Y-m-d') }}"
                                                   required
                                                   class="rounded-lg border border-slate-300 px-2 py-1 text-xs shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                            <button type="submit" class="inline-flex items-center rounded-md border border-green-300 bg-green-100 px-2.5 py-1.5 text-xs font-semibold text-green-800 shadow-sm hover:bg-green-200 transition">Return</button>
                                        </form>
                                    @endif

                                    <form method="POST" action="{{ route('assignments.destroy', $assignment) }}"
                                          data-confirm="Delete this assignment record?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md border border-red-300 bg-red-100 px-2.5 py-1.5 text-xs font-semibold text-red-800 shadow-sm hover:bg-red-200 transition">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-slate-500">
                                No assignments yet. <a href="{{ route('assignments.create') }}" class="font-semibold text-indigo-600">Check out the first asset</a>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($assignments->hasPages())
            <div class="px-4 py-3 border-t border-slate-200">
                {{ $assignments->links() }}
            </div>
        @endif
    </div>
@endsection
