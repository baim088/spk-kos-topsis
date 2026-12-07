@props([
    'title' => 'SPK Kos',
    'subtitle' => null,
    'boxClass' => 'h-9 w-9 rounded-lg bg-[#087A4D] text-white',
    'iconClass' => 'h-6 w-6',
    'titleClass' => 'font-heading text-base font-bold leading-tight text-white',
    'subtitleClass' => 'block text-[11px] font-medium text-white/85',
    'gapClass' => 'gap-2.5',
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center ' . $gapClass]) }}>
    <span class="inline-flex shrink-0 items-center justify-center {{ $boxClass }}">
        <svg class="{{ $iconClass }}" viewBox="0 0 44 44" fill="none" aria-hidden="true">
            <path d="M22 3C13.1634 3 6 10.1634 6 19C6 29.5 22 41 22 41C22 41 38 29.5 38 19C38 10.1634 30.8366 3 22 3Z" fill="currentColor" fill-opacity="0.14" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round" />
            <path d="M13.5 18.5L22 11.5L30.5 18.5" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
            <rect x="16" y="21" width="2.6" height="5.5" rx="1.3" fill="currentColor" />
            <rect x="20.7" y="17.5" width="2.6" height="9" rx="1.3" fill="currentColor" />
            <rect x="25.4" y="19.5" width="2.6" height="7" rx="1.3" fill="currentColor" />
        </svg>
    </span>
    <span>
        <span class="block {{ $titleClass }}">{{ $title }}</span>
        @if ($subtitle)
            <span class="{{ $subtitleClass }}">{{ $subtitle }}</span>
        @endif
    </span>
</span>
