@props(['title', 'description', 'actionLabel' => null, 'actionUrl' => null])

<div {{ $attributes->merge(['class' => 'rounded-2xl border border-[#E5ECE9] bg-white px-6 py-10 text-center']) }}>
    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-xl bg-[#E8F6EF] text-[#087A4D]">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01" />
        </svg>
    </div>
    <h2 class="mt-4 font-heading text-base font-semibold text-[#172B29]">{{ $title }}</h2>
    <p class="mx-auto mt-1.5 max-w-md text-sm leading-relaxed text-[#526461]">{{ $description }}</p>

    @if ($actionLabel && $actionUrl)
        <div class="mt-6">
            <a
                href="{{ $actionUrl }}"
                class="inline-flex min-h-[44px] items-center justify-center rounded-lg bg-[#087A4D] px-5 text-sm font-semibold text-white transition-colors duration-150 hover:bg-[#06643F]"
            >
                {{ $actionLabel }}
            </a>
        </div>
    @endif
</div>
