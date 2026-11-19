@extends('layouts.app')

@section('title', 'Departments')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Departments</h1>
        <p class="text-sm text-slate-500">Organisational units hardware can be checked out to.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 h-fit">
            <h2 class="font-semibold text-slate-900 mb-4">Add Department</h2>
            <form method="POST" action="{{ route('departments.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('name') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="floor" class="block text-sm font-medium text-slate-700">Floor</label>
                    <input type="text" name="floor" id="floor" value="{{ old('floor') }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('floor') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('floor') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Create Department</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Name</th>
                            <th class="px-5 py-3">Floor</th>
                            <th class="px-5 py-3">Assignments</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($departments as $department)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-medium text-slate-800">{{ $department->name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $department->floor }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $department->assignments_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    {{-- Cascades to this department's assignment records. --}}
                                    <form method="POST" action="{{ route('departments.destroy', $department) }}"
                                          data-confirm="Delete {{ $department->name }}? Its {{ $department->assignments_count }} assignment record(s) will also be deleted.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md border border-red-300 bg-red-100 px-2.5 py-1.5 text-xs font-semibold text-red-800 shadow-sm hover:bg-red-200 transition">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-slate-500">No departments yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
