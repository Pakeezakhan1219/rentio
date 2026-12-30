
@props([
    'amount',
    'period' => 'monthly',
    'size' => 'text-xl',
    'color' => 'text-[#1c6b50]',
])

@php
    $periodLabels = [
        'daily' => 'day',
        'weekly' => 'week',
        'monthly' => 'month',
    ];

    $label = $periodLabels[$period] ?? $period;
@endphp

<div class="inline-flex items-baseline gap-1">
    <span class="{{ $size }} {{ $color }} font-extrabold">
        Rs. {{ number_format((float) $amount) }}
    </span>

    <span class="text-xs text-[#858980] font-medium">
        / {{ $label }}
    </span>
</div>
