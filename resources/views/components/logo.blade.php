@props(['compact' => false])

<a href="{{ route('home') }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }} aria-label="Вектор — на главную">
    <span class="relative grid h-9 w-9 shrink-0 place-items-center overflow-hidden rounded-2xl border border-white/10 bg-[#1a1814] text-[#f3eee4]">
        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
            <path d="M4.5 5.5L12 19l7.5-13.5" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 5.5L12 11l3-5.5" stroke="#e08a63" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
    @unless($compact)
        <span class="text-[17px] font-extrabold tracking-[-0.03em] text-ink">Вектор</span>
    @endunless
</a>
