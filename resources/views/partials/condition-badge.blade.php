{{--
    Colour-coded badge for the physical condition field.
    Included as: @include('partials.condition-badge', ['condition' => $asset->condition])
--}}
@php
    $badgeClasses = match ($condition) {
        'New' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'Good' => 'bg-sky-100 text-sky-800 ring-sky-200',
        'Damaged' => 'bg-red-100 text-red-800 ring-red-200',
        default => 'bg-slate-100 text-slate-600 ring-slate-200',
    };
@endphp

<span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $badgeClasses }}">
    {{ $condition }}
</span>
