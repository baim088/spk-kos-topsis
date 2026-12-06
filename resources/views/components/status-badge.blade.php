@props(['variant' => 'neutral', 'label' => ''])

@php
    $classes = match ($variant) {
        'success' => 'bg-[#E8F6EF] text-[#087A4D]',
        'warning' => 'bg-[#FEF3C7] text-[#854D0E]',
        'danger' => 'bg-[#FEE2E2] text-[#991B1B]',
        'info' => 'bg-[#DBEAFE] text-[#1E40AF]',
        default => 'bg-[#F3F6F5] text-[#526461]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-md px-2.5 py-1 text-xs font-medium {$classes}"]) }}>
    {{ $label !== '' ? $label : $slot }}
</span>
