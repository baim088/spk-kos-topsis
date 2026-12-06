@props(['label', 'value', 'note' => null, 'tone' => 'neutral'])

@php
    $iconBg = match ($tone) {
        'success' => 'bg-[#E8F6EF] text-[#087A4D]',
        'warning' => 'bg-[#FEF3C7] text-[#854D0E]',
        'danger' => 'bg-[#FEE2E2] text-[#991B1B]',
        default => 'bg-[#F3F6F5] text-[#003F3B]',
    };
@endphp

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#E5ECE9] bg-white p-5']) }}>
    <div class="flex items-start justify-between gap-3">
        <div>
            <p class="text-xs font-medium text-[#526461]">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-[#172B29] tabular-nums sm:text-3xl">{{ $value }}</p>
        </div>
        @if (isset($icon))
            <span class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $iconBg }}">
                {{ $icon }}
            </span>
        @endif
    </div>
    @if ($note)
        <p class="mt-2 text-xs text-[#526461]">{{ $note }}</p>
    @endif
</div>
