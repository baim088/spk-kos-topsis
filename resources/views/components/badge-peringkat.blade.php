@props(['peringkat'])

@php
    $style = match ((int) $peringkat) {
        1 => 'bg-[#087A4D] text-white',
        2 => 'bg-[#00534C] text-white',
        3 => 'bg-[#DBEAFE] text-[#1E40AF]',
        default => 'bg-[#F3F6F5] text-[#526461]',
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-semibold tabular-nums {$style}"]) }}>
    Peringkat #{{ $peringkat }}
</span>
