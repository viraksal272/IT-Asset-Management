@extends('layouts.app')

@section('title', 'Check Out Asset')

@section('content')
    <div class="mb-6">
        <a href="{{ route('assignments.index') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">&larr; Back to assignments</a>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Check Out Hardware</h1>
        <p class="text-sm text-slate-500">Only assets currently marked <strong>In Stock</strong> are available.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        @if ($availableAssets->isEmpty())
            <div class="rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-800">
                No assets are available for checkout. Register new hardware or process a return first.
                <a href="{{ route('assets.create') }}" class="font-semibold underline">Register an asset</a>.
            </div>
        @else
            <form method="POST" action="{{ route('assignments.store') }}" class="space-y-5">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="md:col-span-2">
                        <label for="asset_id" class="block text-sm font-medium text-slate-700">Asset <span class="text-red-500">*</span></label>
                        <select name="asset_id" id="asset_id" required
                                class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('asset_id') ? 'border-red-400' : 'border-slate-300' }}">
                            <option value="">Select available hardware…</option>
                            @foreach ($availableAssets as $asset)
                                <option value="{{ $asset->id }}" @selected(old('asset_id') == $asset->id)>
                                    {{ $asset->asset_tag }} — {{ $asset->model_name }} ({{ $asset->category?->name ?? 'Uncategorised' }})
                                </option>
                            @endforeach
                        </select>
                        @error('asset_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="employee_name" class="block text-sm font-medium text-slate-700">Employee Name <span class="text-red-500">*</span></label>
                        <input type="text" name="employee_name" id="employee_name" value="{{ old('employee_name') }}" required
                               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('employee_name') ? 'border-red-400' : 'border-slate-300' }}">
                        @error('employee_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="department_id" class="block text-sm font-medium text-slate-700">Department <span class="text-red-500">*</span></label>
                        <select name="department_id" id="department_id" required
                                class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('department_id') ? 'border-red-400' : 'border-slate-300' }}">
                            <option value="">Select a department…</option>
                            @foreach ($departments as $department)
                                <option value="{{ $department->id }}" @selected(old('department_id') == $department->id)>
                                    {{ $department->name }} ({{ $department->floor }})
                                </option>
                            @endforeach
                        </select>
                        @error('department_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="assigned_date" class="block text-sm font-medium text-slate-700">Assigned Date <span class="text-red-500">*</span></label>
                        <input type="date" name="assigned_date" id="assigned_date"
                               value="{{ old('assigned_date', now()->format('Y-m-d')) }}" required
                               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('assigned_date') ? 'border-red-400' : 'border-slate-300' }}">
                        @error('assigned_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label for="notes" class="block text-sm font-medium text-slate-700">Notes</label>
                        <textarea name="notes" id="notes" rows="3" placeholder="Optional checkout notes…"
                                  class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('notes') ? 'border-red-400' : 'border-slate-300' }}">{{ old('notes') }}</textarea>
                        @error('notes') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="flex items-center gap-3 pt-2 border-t border-slate-100">
                    <button type="submit" class="rounded-lg bg-indigo-600 px-5 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
                        Check Out Asset
                    </button>
                    <a href="{{ route('assignments.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-slate-600 hover:text-slate-900">Cancel</a>
                </div>
            </form>
        @endif
    </div>
@endsection
