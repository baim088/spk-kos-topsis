@props(['title', 'stepNumber' => null, 'formula' => null])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-[#E5ECE9] bg-white p-5 sm:p-6']) }}>
    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
        <div class="flex items-center gap-3">
            @if ($stepNumber)
                <span class="inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-[#E8F6EF] text-sm font-bold text-[#087A4D] tabular-nums">
                    {{ $stepNumber }}
                </span>
            @endif
            <h2 class="font-heading text-base font-semibold text-[#172B29] sm:text-lg">{{ $title }}</h2>
        </div>

        @if ($formula)
            <code class="rounded-lg bg-[#F3F6F5] px-3 py-1.5 text-xs font-medium text-[#172B29]">{{ $formula }}</code>
        @endif
    </div>

    @if (isset($description))
        <div class="mt-2 text-sm text-[#526461]">
            {{ $description }}
        </div>
    @endif

    <div class="mt-4 overflow-x-auto rounded-xl border border-[#E5ECE9]">
        {{ $slot }}
    </div>
</section>
