@extends('layouts.admin')

@section('title', 'Обратная связь курса')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="section-eyebrow">Обратная связь</p>
            <h1 class="mt-1 text-3xl font-extrabold tracking-tight">Обратная связь курса</h1>
            <p class="mt-1 max-w-2xl text-sm text-muted">Финальная форма после 95% прогресса. Здесь можно посмотреть и отредактировать ответы перед выдачей сертификата.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.feedback.index') }}" class="btn-secondary px-4 py-2.5 text-xs">Отзывы о тренажёрах</a>
            <a href="{{ route('admin.analytics.index') }}" class="btn-secondary px-4 py-2.5 text-xs">Аналитика</a>
        </div>
    </div>

    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat label="Ответов" :value="$total" hint="финальных форм" icon="edit" tone="brand" />
        <x-stat label="Средняя оценка" :value="$average !== null ? number_format($average, 2, ',', ' ') : '—'" hint="из 5" icon="star" tone="amber" />
        <x-stat label="Ниже 3" :value="$low" hint="требуют внимания" icon="warning" tone="coral" />
        <x-stat label="Сертификатов" :value="$certificates" hint="выдано всего" icon="check-circle" tone="mint" />
    </div>

    <div class="mt-5 grid gap-5 lg:grid-cols-[1fr_1.4fr]">
        <section class="card p-5">
            <p class="section-eyebrow">Распределение</p>
            <h2 class="mt-1 text-lg font-extrabold">Оценки 1–5</h2>

            <div class="mt-4 space-y-2.5">
                @foreach([5, 4, 3, 2, 1] as $rating)
                    @php
                        $count = (int) ($distribution[$rating] ?? 0);
                        $share = $total > 0 ? round($count / $total * 100) : 0;
                    @endphp
                    <div class="flex items-center gap-3">
                        <span class="w-8 text-xs font-extrabold {{ $rating < 3 ? 'text-coral-ink' : 'text-ink' }}">{{ $rating }} ★</span>
                        <div class="h-2 flex-1 overflow-hidden rounded-full bg-paper-deep">
                            <div class="h-full rounded-full {{ $rating < 3 ? 'bg-coral' : 'bg-mint' }}" style="width: {{ $share }}%;"></div>
                        </div>
                        <span class="w-16 text-right text-[11px] font-semibold text-muted">{{ $count }} · {{ $share }}%</span>
                    </div>
                @endforeach
            </div>

            @if($useful->isNotEmpty())
                <div class="mt-5">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-muted">Что оказалось полезнее</p>
                    <div class="mt-2 space-y-1.5">
                        @foreach(['trainers' => 'Тренажёры', 'theory' => 'Теория', 'shorts' => 'Шортсы', 'diagnostics' => 'Диагностика'] as $key => $label)
                            @if($useful->has($key))
                                <div class="flex items-center justify-between rounded-xl bg-paper/60 px-3 py-2 text-[11px] font-semibold">
                                    <span class="text-ink-soft">{{ $label }}</span>
                                    <span class="text-muted">{{ $useful[$key] }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </section>

        <section class="card overflow-hidden">
            <div class="flex items-center justify-between border-b border-line/70 px-5 py-4">
                <div>
                    <p class="section-eyebrow">Ответы</p>
                    <h2 class="mt-1 text-lg font-extrabold">Последние формы</h2>
                </div>
                <span class="text-[10px] font-semibold text-muted">{{ $feedback->total() }} записей</span>
            </div>

            <div class="divide-y divide-line/60">
                @forelse($feedback as $item)
                    <article class="px-5 py-4">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-bold">{{ $item->user?->name }}</p>
                                <p class="mt-0.5 text-[11px] text-muted">
                                    {{ $item->user?->group?->name ?? 'Без группы' }} · {{ $item->created_at?->translatedFormat('j F Y, H:i') }}
                                    @if($item->useful)
                                        · полезнее: {{ ['trainers' => 'тренажёры', 'theory' => 'теория', 'shorts' => 'шортсы', 'diagnostics' => 'диагностика'][$item->useful] ?? $item->useful }}
                                    @endif
                                </p>
                            </div>
                            <span class="chip {{ $item->rating < 3 ? 'border-coral/20 bg-coral-soft text-coral-ink' : 'border-mint/20 bg-mint-soft text-mint-ink' }}">
                                {{ $item->rating }} ★
                            </span>
                        </div>

                        <div class="mt-2 grid gap-2 sm:grid-cols-2">
                            <div class="rounded-2xl bg-paper/60 px-4 py-3">
                                <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-muted">Что понравилось</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">{{ $item->liked ?: '—' }}</p>
                            </div>
                            <div class="rounded-2xl bg-paper/60 px-4 py-3">
                                <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-muted">Что улучшить</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink-soft">{{ $item->improve ?: '—' }}</p>
                            </div>
                        </div>

                        <details class="mt-2">
                            <summary class="cursor-pointer text-[10px] font-semibold text-muted underline decoration-line underline-offset-2 transition hover:text-ink">Изменить ответ</summary>
                            <form method="POST" action="{{ route('admin.feedback.course.update', $item) }}" class="mt-3 space-y-2">
                                @csrf
                                @method('PUT')

                                <div class="grid gap-2 sm:grid-cols-2">
                                    <div>
                                        <label class="label" for="rating-{{ $item->id }}">Оценка</label>
                                        <select id="rating-{{ $item->id }}" name="rating" class="input py-2.5 text-xs">
                                            @foreach([5, 4, 3, 2, 1] as $rating)
                                                <option value="{{ $rating }}" @selected($item->rating === $rating)>{{ $rating }} ★</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="label" for="useful-{{ $item->id }}">Что полезнее</label>
                                        <select id="useful-{{ $item->id }}" name="useful" class="input py-2.5 text-xs">
                                            <option value="">Не выбрано</option>
                                            @foreach(['trainers' => 'Тренажёры', 'theory' => 'Теория', 'shorts' => 'Шортсы', 'diagnostics' => 'Диагностика'] as $value => $label)
                                                <option value="{{ $value }}" @selected($item->useful === $value)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="label" for="liked-{{ $item->id }}">Что понравилось</label>
                                    <textarea id="liked-{{ $item->id }}" name="liked" rows="2" class="textarea text-xs" required>{{ $item->liked }}</textarea>
                                </div>

                                <div>
                                    <label class="label" for="improve-{{ $item->id }}">Что улучшить</label>
                                    <textarea id="improve-{{ $item->id }}" name="improve" rows="2" class="textarea text-xs">{{ $item->improve }}</textarea>
                                </div>

                                <button type="submit" class="btn-secondary px-4 py-2.5 text-xs">Сохранить</button>
                            </form>
                        </details>
                    </article>
                @empty
                    <p class="px-5 py-12 text-center text-sm text-muted">Финальных форм пока нет.</p>
                @endforelse
            </div>

            @if($feedback->hasPages())
                <div class="border-t border-line/70 px-5 py-4">{{ $feedback->links() }}</div>
            @endif
        </section>
    </div>
@endsection
