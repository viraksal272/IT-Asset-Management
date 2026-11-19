@extends('layouts.app')

@section('title', 'Suppliers')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-900">Suppliers</h1>
        <p class="text-sm text-slate-500">Vendors that provide hardware to the organisation.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-5 h-fit">
            <h2 class="font-semibold text-slate-900 mb-4">Add Supplier</h2>
            <form method="POST" action="{{ route('suppliers.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="company_name" class="block text-sm font-medium text-slate-700">Company Name</label>
                    <input type="text" name="company_name" id="company_name" value="{{ old('company_name') }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('company_name') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('company_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="contact_person" class="block text-sm font-medium text-slate-700">Contact Person</label>
                    <input type="text" name="contact_person" id="contact_person" value="{{ old('contact_person') }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('contact_person') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('contact_person') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700">Phone</label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required
                           class="mt-1 block w-full rounded-lg border px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('phone') ? 'border-red-400' : 'border-slate-300' }}">
                    @error('phone') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">Create Supplier</button>
            </form>
        </div>

        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Company</th>
                            <th class="px-5 py-3">Contact</th>
                            <th class="px-5 py-3">Phone</th>
                            <th class="px-5 py-3">Assets</th>
                            <th class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($suppliers as $supplier)
                            <tr class="hover:bg-slate-50">
                                <td class="px-5 py-3 font-medium text-slate-800">{{ $supplier->company_name }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $supplier->contact_person }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $supplier->phone }}</td>
                                <td class="px-5 py-3 text-slate-600">{{ $supplier->assets_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    {{-- Cascades to every asset purchased from this supplier. --}}
                                    <form method="POST" action="{{ route('suppliers.destroy', $supplier) }}"
                                          data-confirm="Delete {{ $supplier->company_name }}? Its {{ $supplier->assets_count }} asset(s) and their assignments will also be deleted.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center rounded-md border border-red-300 bg-red-100 px-2.5 py-1.5 text-xs font-semibold text-red-800 shadow-sm hover:bg-red-200 transition">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-5 py-10 text-center text-slate-500">No suppliers yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
