@props(['type' => 'info', 'message' => null])

@php
    $styles = match ($type) {
        'success' => 'border-[#087A4D]/25 bg-[#E8F6EF] text-[#087A4D]',
        'warning' => 'border-[#854D0E]/25 bg-[#FEF3C7] text-[#854D0E]',
        'danger' => 'border-[#991B1B]/25 bg-[#FEE2E2] text-[#991B1B]',
        default => 'border-[#1E40AF]/25 bg-[#DBEAFE] text-[#1E40AF]',
    };
@endphp

<div {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-xl border px-4 py-3 text-sm {$styles}", 'role' => $type === 'danger' ? 'alert' : 'status']) }}>
    @if ($type === 'success')
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6L9 17l-5-5" />
        </svg>
    @elseif ($type === 'warning')
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0Z" />
        </svg>
    @elseif ($type === 'danger')
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
        </svg>
    @else
        <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0-4h.01" />
        </svg>
    @endif

    <div class="flex-1 leading-relaxed">
        @if ($message)
            <p>{{ $message }}</p>
        @else
            {{ $slot }}
        @endif
    </div>
</div>
