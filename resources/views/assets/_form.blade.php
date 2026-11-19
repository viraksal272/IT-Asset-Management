{{--
    Shared field set for assets/create and assets/edit.
    $asset is null on create; old() always wins when validation fails.
--}}
@php($asset = $asset ?? null)

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="asset_tag" class="block text-sm font-medium text-slate-700">Asset Tag <span class="text-red-500">*</span></label>
        <input type="text" name="asset_tag" id="asset_tag"
               value="{{ old('asset_tag', $asset->asset_tag ?? '') }}" required
               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('asset_tag') ? 'border-red-400' : 'border-slate-300' }}">
        @error('asset_tag') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="serial_number" class="block text-sm font-medium text-slate-700">Serial Number <span class="text-red-500">*</span></label>
        <input type="text" name="serial_number" id="serial_number"
               value="{{ old('serial_number', $asset->serial_number ?? '') }}" required
               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('serial_number') ? 'border-red-400' : 'border-slate-300' }}">
        @error('serial_number') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="model_name" class="block text-sm font-medium text-slate-700">Model Name <span class="text-red-500">*</span></label>
        <input type="text" name="model_name" id="model_name"
               value="{{ old('model_name', $asset->model_name ?? '') }}" required
               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('model_name') ? 'border-red-400' : 'border-slate-300' }}">
        @error('model_name') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="category_id" class="block text-sm font-medium text-slate-700">Category <span class="text-red-500">*</span></label>
        <select name="category_id" id="category_id" required
                class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('category_id') ? 'border-red-400' : 'border-slate-300' }}">
            <option value="">Select a category…</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $asset->category_id ?? '') == $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="supplier_id" class="block text-sm font-medium text-slate-700">Supplier <span class="text-red-500">*</span></label>
        <select name="supplier_id" id="supplier_id" required
                class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('supplier_id') ? 'border-red-400' : 'border-slate-300' }}">
            <option value="">Select a supplier…</option>
            @foreach ($suppliers as $supplier)
                <option value="{{ $supplier->id }}" @selected(old('supplier_id', $asset->supplier_id ?? '') == $supplier->id)>
                    {{ $supplier->company_name }}
                </option>
            @endforeach
        </select>
        @error('supplier_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="purchase_cost" class="block text-sm font-medium text-slate-700">Purchase Cost (USD) <span class="text-red-500">*</span></label>
        <input type="number" step="0.01" min="0" name="purchase_cost" id="purchase_cost"
               value="{{ old('purchase_cost', $asset->purchase_cost ?? '') }}" required
               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('purchase_cost') ? 'border-red-400' : 'border-slate-300' }}">
        @error('purchase_cost') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="purchase_date" class="block text-sm font-medium text-slate-700">Purchase Date <span class="text-red-500">*</span></label>
        <input type="date" name="purchase_date" id="purchase_date"
               value="{{ old('purchase_date', isset($asset) ? $asset->purchase_date?->format('Y-m-d') : '') }}" required
               class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('purchase_date') ? 'border-red-400' : 'border-slate-300' }}">
        @error('purchase_date') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="condition" class="block text-sm font-medium text-slate-700">Condition <span class="text-red-500">*</span></label>
        <select name="condition" id="condition" required
                class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('condition') ? 'border-red-400' : 'border-slate-300' }}">
            @foreach (\App\Models\Asset::CONDITIONS as $condition)
                <option value="{{ $condition }}" @selected(old('condition', $asset->condition ?? 'New') === $condition)>{{ $condition }}</option>
            @endforeach
        </select>
        @error('condition') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="status" class="block text-sm font-medium text-slate-700">Status <span class="text-red-500">*</span></label>
        <select name="status" id="status" required
                class="mt-1 block w-full rounded-lg border px-3 py-2 shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('status') ? 'border-red-400' : 'border-slate-300' }}">
            @foreach (\App\Models\Asset::STATUSES as $status)
                <option value="{{ $status }}" @selected(old('status', $asset->status ?? 'In Stock') === $status)>{{ $status }}</option>
            @endforeach
        </select>
        @error('status') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="md:col-span-2">
        <label for="photo" class="block text-sm font-medium text-slate-700">Hardware Photo</label>
        <input type="file" name="photo" id="photo" accept="image/jpeg,image/png,image/webp"
               class="mt-1 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-indigo-700 hover:file:bg-indigo-100">
        <p class="mt-1 text-xs text-slate-500">Optional. JPG, PNG or WebP, maximum 2&nbsp;MB.</p>
        @error('photo') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror

        {{-- Preview the currently stored image when editing. --}}
        @if (isset($asset) && $asset?->photo)
            <div class="mt-3 flex items-center gap-3">
                <img src="{{ asset('storage/'.$asset->photo) }}" alt="Current photo of {{ $asset->asset_tag }}"
                     class="h-20 w-20 rounded-lg object-cover border border-slate-200">
                <p class="text-xs text-slate-500">Uploading a new image replaces and deletes this file.</p>
            </div>
        @endif
    </div>
</div>
