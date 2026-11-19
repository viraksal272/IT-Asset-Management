{{--
    Colour-coded badge for both asset statuses (Deployed / In Stock / Repairs)
    and assignment statuses (Assigned / Returned). Included as:
    @include('partials.status-badge', ['status' => $asset->status])
--}}
@php
    $badgeClasses = match ($status) {
        'Deployed' => 'bg-blue-100 text-blue-800 ring-blue-200',
        'In Stock' => 'bg-green-100 text-green-800 ring-green-200',
        'Repairs' => 'bg-amber-100 text-amber-800 ring-amber-200',
        'Assigned' => 'bg-indigo-100 text-indigo-800 ring-indigo-200',
        'Returned' => 'bg-slate-100 text-slate-600 ring-slate-200',
        default => 'bg-slate-100 text-slate-600 ring-slate-200',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $badgeClasses }}">
    {{ $status }}
</span>
