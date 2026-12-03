@props(['egg', 'class' => ''])

@php
    $eligible = \App\Support\EasterEggs::isEligible(auth()->user());
@endphp

@if($eligible)
    <div
        class="{{ $class }}"
        x-data="easterStar({
            egg: {{ (int) $egg }},
            url: '{{ route('easter-eggs.find', (int) $egg) }}',
            csrf: '{{ csrf_token() }}'
        })"
    >
        <button
            type="button"
            @click="open()"
            class="group inline-grid h-8 w-8 place-items-center rounded-full text-muted/40 transition hover:bg-amber-soft hover:text-amber focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-amber/40"
            aria-label="Секретная звезда"
            title="★"
        >
            <svg viewBox="0 0 24 24" fill="currentColor" class="h-3.5 w-3.5 transition duration-500 group-hover:rotate-[72deg] group-hover:scale-110" aria-hidden="true">
                <path d="M12 2.6l2.6 6.2 6.7.55-5.1 4.36 1.55 6.55L12 16.7l-5.75 3.56 1.55-6.55-5.1-4.36 6.7-.55L12 2.6z" />
            </svg>
        </button>

        <template x-teleport="body">
            <div
                x-show="visible"
                x-cloak
                x-transition.opacity.duration.200ms
                class="fixed inset-0 z-[130] flex items-center justify-center bg-inverse/80 p-4 backdrop-blur-md"
                @keydown.escape.window="close()"
                role="dialog"
                aria-modal="true"
                :aria-label="data?.title ?? 'Пасхалка'"
            >
                <div
                    class="relative max-h-[92dvh] w-full max-w-3xl overflow-auto rounded-[1.5rem] border border-line bg-surface shadow-2xl"
                    @click.outside="close()"
                    x-transition:enter="transition duration-300 ease-out"
                    x-transition:enter-start="translate-y-4 scale-[0.98] opacity-0"
                    x-transition:enter-end="translate-y-0 scale-100 opacity-100"
                >
                    <div class="flex items-center justify-between border-b border-line px-5 py-3">
                        <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-muted">Секрет найден</p>
                        <button type="button" @click="close()" class="grid h-8 w-8 place-items-center rounded-full text-muted transition hover:bg-paper-deep hover:text-ink" aria-label="Закрыть">
                            <x-icon name="close" class="h-4 w-4" />
                        </button>
                    </div>

                    <div class="grid gap-0 md:grid-cols-[1.35fr_1fr]">
                        <div class="bg-paper-deep p-3 sm:p-4">
                            <template x-if="data">
                                <img :src="data.image" :alt="data.title" class="max-h-[58dvh] w-full rounded-xl object-contain">
                            </template>
                            <div x-show="loading" class="grid h-64 place-items-center text-xs font-semibold text-muted">Открываем звезду…</div>
                        </div>

                        <div class="flex flex-col justify-between p-5 sm:p-6">
                            <div>
                                <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-amber-ink" x-text="data ? 'Пасхалка ' + String(data.egg).padStart(2, '0') : 'Пасхалка'"></p>
                                <h2 class="mt-2 text-2xl font-extrabold tracking-tight" x-text="data?.title ?? '…'"></h2>
                                <p class="mt-1 text-xs font-semibold text-muted" x-text="data?.subtitle ?? ''"></p>
                                <p class="mt-4 text-sm leading-relaxed text-ink-soft" x-text="data?.description ?? ''"></p>
                                <p x-show="error" x-text="error" class="mt-3 text-xs font-semibold text-rose"></p>
                            </div>

                            <div class="mt-6 space-y-2">
                                <a :href="data?.download" x-bind:class="data ? '' : 'pointer-events-none opacity-50'" class="btn-primary w-full py-3 text-xs" download>
                                    Скачать PNG
                                </a>
                                <a href="{{ route('easter-eggs.index') }}" class="btn-secondary w-full py-3 text-xs">Вся коллекция</a>
                                <p class="pt-1 text-center font-mono text-[9px] uppercase tracking-[0.16em] text-muted" x-text="data ? 'Найдено ' + data.found + ' из ' + data.total : ''"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
    </div>
@endif
