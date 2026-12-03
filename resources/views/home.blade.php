@php
    $theme = \App\Support\Preferences::theme();
    $tone = \App\Support\Preferences::tone();
    $quotePhoto = \App\Support\PhotoLibrary::get('media/photos/students-smiling.jpg');
    $siteUrl = url('/');
    $siteDescription = '«Вектор» — практикум по эмоциональному интеллекту и мотивации для студентов СПО: диагностика, '.$trainerCount.' упражнений, 18 презентаций, дневник эмоций и сертификат.';
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'EducationalOrganization',
                '@id' => $siteUrl.'#organization',
                'name' => 'Вектор',
                'url' => $siteUrl,
                'logo' => asset('app-icons/icon-512.png'),
                'description' => 'Практикум по эмоциональному интеллекту и мотивации для студентов среднего профессионального образования.',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressCountry' => 'RU',
                ],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $siteUrl.'#website',
                'url' => $siteUrl,
                'name' => 'Вектор',
                'inLanguage' => 'ru-RU',
                'publisher' => ['@id' => $siteUrl.'#organization'],
            ],
            [
                '@type' => 'Course',
                'name' => 'Эмоциональный интеллект и мотивация',
                'description' => 'Практический курс для студентов СПО: понимание эмоций, саморегуляция, эмпатия, коммуникация и мотивация.',
                'provider' => ['@id' => $siteUrl.'#organization'],
                'inLanguage' => 'ru-RU',
                'isAccessibleForFree' => true,
                'hasCourseInstance' => [
                    '@type' => 'CourseInstance',
                    'courseMode' => 'online',
                    'courseWorkload' => 'PT20H',
                ],
            ],
        ],
    ];
    $wheel = [
        ['color' => '#c05a3a', 'label' => 'злость'],
        ['color' => '#a8731f', 'label' => 'тревога'],
        ['color' => '#55745c', 'label' => 'спокойствие'],
        ['color' => '#6a5a8a', 'label' => 'обида'],
        ['color' => '#8f3b24', 'label' => 'стыд'],
        ['color' => '#7a5312', 'label' => 'радость'],
        ['color' => '#3f6249', 'label' => 'усталость'],
        ['color' => '#514374', 'label' => 'надежда'],
    ];
@endphp
<!DOCTYPE html>
<html lang="ru" class="h-full scroll-smooth" data-theme="{{ $theme }}" data-tone="{{ $tone }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="{{ $theme === 'dark' ? '#14110d' : '#f3eee4' }}">
    <script nonce="{{ request()->attributes->get('csp_nonce') }}">document.documentElement.classList.add('js');</script>
    <x-seo
        title="Практикум по эмоциональному интеллекту для студентов СПО"
        :description="$siteDescription"
        image="media/photos/students-smiling.jpg"
        :image-width="1778"
        :image-height="1000"
        robots="index,follow"
        :json-ld="$structuredData"
    />
    @include('partials.pwa-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full overflow-x-hidden bg-paper text-ink">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-lg focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-paper">
    К содержанию
</a>

<header
    class="fixed inset-x-0 top-0 z-50 pt-[env(safe-area-inset-top)] transition-colors duration-200"
    x-data="{ scrolled: false, menu: false }"
    @scroll.window="scrolled = window.scrollY > 12"
    :class="scrolled || menu ? 'border-b border-line bg-paper/95 backdrop-blur-lg' : 'border-b border-transparent'"
>
    <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between px-5 sm:px-8">
        <x-logo />

        <nav class="hidden items-center gap-7 text-[13px] font-medium text-ink-soft lg:flex" aria-label="Разделы страницы">
            <a href="#how" class="transition-colors hover:text-ink">Как устроено</a>
            <a href="#modules" class="transition-colors hover:text-ink">Модули</a>
            <a href="#diagnostics" class="transition-colors hover:text-ink">Диагностика</a>
            <a href="#guide" class="transition-colors hover:text-ink">Маршрут</a>
        </nav>

        <div class="flex items-center gap-3">
            @auth
                <a href="{{ route('dashboard') }}" class="hidden text-[13px] font-medium text-ink-soft transition-colors hover:text-ink sm:block">В кабинет</a>
            @else
                <a href="{{ route('login') }}" class="hidden text-[13px] font-medium text-ink-soft transition-colors hover:text-ink sm:block">Войти</a>
            @endauth
            <a href="{{ auth()->check() ? route('dashboard') : route('login') }}" class="group inline-flex h-9 items-center gap-2 rounded-[0.625rem] bg-ink pl-4 pr-1.5 text-[12px] font-medium text-paper transition-colors hover:bg-brand-deep">
                {{ auth()->check() ? 'Продолжить' : 'Начать' }}
                <span class="grid h-6 w-6 place-items-center rounded-md bg-white/10">
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </span>
            </a>
            <button type="button" @click="menu = !menu" class="grid h-9 w-9 place-items-center rounded-[0.625rem] border border-line text-ink lg:hidden" :aria-expanded="menu.toString()" aria-label="Меню">
                <x-icon name="menu" x-show="!menu" class="h-4 w-4" />
                <x-icon name="close" x-show="menu" x-cloak class="h-4 w-4" />
            </button>
        </div>
    </div>

    <div x-show="menu" x-cloak class="border-t border-line bg-paper px-5 py-3 lg:hidden">
        <nav class="grid gap-1" aria-label="Мобильная навигация">
            @foreach([['#how', 'Как устроено'], ['#modules', 'Модули'], ['#diagnostics', 'Диагностика'], ['#principles', 'Принципы'], ['#guide', 'Маршрут']] as [$href, $label])
                <a href="{{ $href }}" @click="menu = false" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink-soft transition-colors hover:bg-surface">{{ $label }}</a>
            @endforeach
        </nav>
    </div>
</header>

<main id="main" class="pt-16">
    <section class="mx-auto max-w-[1280px] px-5 pb-16 pt-12 sm:px-8 sm:pt-16 lg:pb-24 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-[1.02fr_0.98fr] lg:items-center lg:gap-16">
            <div>
                <p class="font-mono text-[11px] tracking-[0.02em] text-muted">Практикум для СПО · {{ $trainerCount }} {{ \App\Support\Text::plural($trainerCount, 'упражнение', 'упражнения', 'упражнений') }}</p>

                <h1 class="mt-5 max-w-2xl font-display text-[clamp(2.9rem,7.2vw,5.7rem)] leading-[0.98] text-ink">
                    Из «надо»<br>
                    в <span class="text-brand">«хочу»</span>
                </h1>

                <p class="mt-6 max-w-lg text-base leading-relaxed text-ink-soft">
                    {{ tone('home.hero.lead') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('login') }}" class="btn-primary h-11 px-5">
                        {{ tone('home.hero.cta') }}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="#how" class="inline-flex h-11 items-center gap-2 px-1 text-sm font-medium text-ink-soft transition-colors hover:text-ink">
                        Как это работает
                        <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <dl class="mt-10 grid max-w-lg grid-cols-2 gap-x-8 gap-y-5 border-t border-line pt-6 sm:grid-cols-4">
                    @foreach([
                        ['value' => '5', 'label' => 'модулей'],
                        ['value' => (string) $trainerCount, 'label' => \App\Support\Text::plural($trainerCount, 'упражнение', 'упражнения', 'упражнений')],
                        ['value' => (string) $eiFormatsCount, 'label' => 'диагностики'],
                        ['value' => '18', 'label' => 'презентаций'],
                    ] as $stat)
                        <div>
                            <dt class="font-mono text-xl font-medium tabular-nums text-ink">{{ $stat['value'] }}</dt>
                            <dd class="mt-0.5 text-[11px] text-muted">{{ $stat['label'] }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            <div class="relative" data-reveal="scale">
                <div class="rounded-[1.25rem] border border-line bg-surface p-5 shadow-soft sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-mono text-[10px] text-muted">Карта дня · 6 минут</p>
                            <p class="mt-2 max-w-xs text-sm font-medium leading-snug text-ink">Что вы замечаете прямо сейчас?</p>
                        </div>
                        <span class="font-mono text-[10px] tabular-nums text-muted">2 / 3</span>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-[1fr_auto] sm:items-center">
                        <div>
                            <p class="font-display text-2xl leading-tight text-ink">«Злюсь не на мастера, а на несправедливость»</p>
                            <p class="mt-2 text-[11px] leading-relaxed text-muted">Заметка из дневника · 28 ноября, вечер</p>
                            <div class="mt-4 flex flex-wrap gap-1.5">
                                <span class="chip border-brand/25 bg-brand-soft text-brand-deep">злость</span>
                                <span class="chip">обида</span>
                                <span class="chip">3 из 5</span>
                            </div>
                        </div>

                        <svg viewBox="0 0 120 120" class="mx-auto h-28 w-28 shrink-0" role="img" aria-label="Колесо эмоций: выделена злость">
                            @foreach($wheel as $index => $segment)
                                @php
                                    $start = deg2rad($index * 45 - 90);
                                    $end = deg2rad(($index + 1) * 45 - 90);
                                    $x1 = 60 + 54 * cos($start);
                                    $y1 = 60 + 54 * sin($start);
                                    $x2 = 60 + 54 * cos($end);
                                    $y2 = 60 + 54 * sin($end);
                                @endphp
                                <path
                                    d="M60 60 L{{ round($x1, 2) }} {{ round($y1, 2) }} A54 54 0 0 1 {{ round($x2, 2) }} {{ round($y2, 2) }} Z"
                                    fill="{{ $segment['color'] }}"
                                    opacity="{{ $index === 0 ? '1' : '0.26' }}"
                                />
                            @endforeach
                            <circle cx="60" cy="60" r="25" fill="var(--color-surface)" />
                            <text x="60" y="64" text-anchor="middle" font-size="9" fill="var(--color-muted)" font-family="Manrope, sans-serif">3 / 5</text>
                        </svg>
                    </div>

                    <div class="mt-5 border-t border-line pt-4">
                        <div class="flex items-center justify-between text-[10px] text-muted">
                            <span>Интенсивность за неделю</span>
                            <span class="font-mono tabular-nums">3,2 / 5</span>
                        </div>
                        <div class="mt-2 flex h-9 items-end gap-1.5">
                            @foreach([35, 55, 42, 70, 48, 62, 80] as $index => $height)
                                <span class="flex-1 rounded-sm {{ $index === 6 ? 'bg-brand' : 'bg-paper-deep' }}" style="height: {{ $height }}%;"></span>
                            @endforeach
                        </div>
                        <div class="mt-1 flex justify-between font-mono text-[9px] text-muted">
                            <span>пн</span><span>вт</span><span>ср</span><span>чт</span><span>пт</span><span>сб</span><span>вс</span>
                        </div>
                    </div>
                </div>

                <div class="mt-3 flex items-center justify-between font-mono text-[10px] text-muted">
                    <span>дневник · 3 записи сегодня</span>
                    <span>серия 6 дней</span>
                </div>
            </div>
        </div>
    </section>

    <div class="border-y border-line">
        <div class="mx-auto flex max-w-[1280px] flex-wrap items-center gap-x-8 gap-y-2 px-5 py-4 text-[12px] text-muted sm:px-8">
            <span>эмоции — это информация</span>
            <span class="h-px w-8 bg-line"></span>
            <span>практика вместо лекций</span>
            <span class="h-px w-8 bg-line"></span>
            <span>динамика, а не ярлыки</span>
        </div>
    </div>

    <section id="how" class="mx-auto max-w-[1280px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
        <div class="grid gap-12 lg:grid-cols-[0.78fr_1.22fr] lg:gap-20">
            <div data-reveal>
                <p class="font-mono text-[11px] text-muted">01 / 06</p>
                <h2 class="mt-3 font-display text-4xl leading-[1.02] text-ink sm:text-5xl">{{ tone('home.how.title') }}</h2>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-muted">{{ tone('home.how.lead') }}</p>
                <a href="#modules" class="mt-6 inline-flex items-center gap-2 text-sm font-medium text-ink transition-colors hover:text-brand">
                    Что внутри
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="relative border-t border-line pl-6 sm:pl-8">
                <span class="absolute bottom-0 left-0 top-0 w-px bg-line"></span>
                <span class="absolute left-0 top-0 h-px w-6 bg-brand sm:w-8"></span>
                @foreach([
                    ['n' => '01', 'icon' => 'chart', 'title' => tone('home.how.step1.title'), 'text' => tone('home.how.step1.text')],
                    ['n' => '02', 'icon' => 'target', 'title' => tone('home.how.step2.title'), 'text' => tone('home.how.step2.text')],
                    ['n' => '03', 'icon' => 'sparkles', 'title' => tone('home.how.step3.title'), 'text' => tone('home.how.step3.text')],
                ] as $step)
                    <article class="grid grid-cols-[auto_1fr] gap-4 border-b border-line py-6 last:border-b-0 sm:grid-cols-[48px_1fr_auto] sm:items-start sm:gap-6" data-reveal>
                        <span class="font-mono text-[10px] text-muted">{{ $step['n'] }}</span>
                        <div>
                            <h3 class="font-display text-2xl text-ink">{{ \Illuminate\Support\Str::after($step['title'], '. ') }}</h3>
                            <p class="mt-1.5 max-w-xl text-sm leading-relaxed text-muted">{{ $step['text'] }}</p>
                        </div>
                        <span class="hidden h-8 w-8 place-items-center rounded-md border border-line text-muted sm:grid">
                            <x-icon :name="$step['icon']" class="h-4 w-4" />
                        </span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden border-y border-line">
        <x-photo path="media/photos/students-smiling.jpg" credit="none" class="h-[58vh] min-h-[420px] w-full sm:h-[64vh]" img-class="h-full w-full object-cover" />
        <div class="pointer-events-none absolute inset-0 bg-inverse/55"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto max-w-[1280px] px-5 pb-10 sm:px-8 sm:pb-14">
            <p class="max-w-4xl font-display text-3xl leading-[1.12] text-white sm:text-4xl lg:text-5xl" data-reveal>
                {{ tone('home.quote') }}
            </p>
            <div class="mt-5 flex flex-wrap items-center gap-3 font-mono text-[9px] text-white/60">
                <span>Вектор · практикум</span>
                <span class="h-px w-8 bg-white/25"></span>
                @if($quotePhoto)
                    <a href="{{ $quotePhoto['author_url'] }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">Фото: {{ $quotePhoto['author'] }}</a>
                    <span>/</span>
                    <a href="{{ $quotePhoto['source_url'] }}" target="_blank" rel="noopener noreferrer" class="transition-colors hover:text-white">{{ $quotePhoto['source'] }}</a>
                @endif
            </div>
        </div>
    </section>

    <section id="modules" class="mx-auto max-w-[1280px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
        <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end" data-reveal>
            <div class="max-w-2xl">
                <p class="font-mono text-[11px] text-muted">02 / 06</p>
                <h2 class="mt-3 font-display text-4xl leading-[1.02] text-ink sm:text-5xl">{{ tone('home.modules.title') }}</h2>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-muted">{{ tone('home.modules.lead') }}</p>
            </div>
            <a href="{{ route('login') }}" class="btn-secondary shrink-0 px-5 py-2.5 text-xs">
                {{ tone('home.modules.cta') }}
                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
            </a>
        </div>

        <div class="mt-10 border-t border-line">
            @foreach($modules as $module)
                <a href="{{ route('login') }}" class="group grid grid-cols-[auto_1fr_auto] items-center gap-4 border-b border-line py-5 transition-colors hover:bg-surface/60 sm:grid-cols-[56px_1fr_auto_auto] sm:gap-6 sm:py-6" data-reveal>
                    <span class="font-mono text-[10px] tabular-nums text-muted">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="flex min-w-0 items-center gap-4">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md border border-line text-muted transition-colors group-hover:text-brand">
                            <x-icon :name="$module->icon ?: 'sparkles'" class="h-4 w-4" />
                        </span>
                        <div class="min-w-0">
                            <h3 class="truncate font-display text-2xl text-ink">{{ $module->title }}</h3>
                            <p class="mt-0.5 truncate text-xs leading-relaxed text-muted">{{ $module->subtitle }}</p>
                        </div>
                    </div>
                    <span class="hidden font-mono text-[10px] tabular-nums text-muted sm:block">{{ $module->trainers_count }} {{ \App\Support\Text::plural($module->trainers_count, 'упражнение', 'упражнения', 'упражнений') }}</span>
                    <span class="grid h-8 w-8 place-items-center rounded-md border border-line text-muted transition-colors group-hover:border-ink group-hover:bg-paper-deep group-hover:text-ink">
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </span>
                </a>
            @endforeach

            <div class="grid grid-cols-[auto_1fr_auto] items-center gap-4 border-b border-line bg-inverse px-4 py-5 text-white sm:grid-cols-[56px_1fr_auto_auto] sm:gap-6 sm:px-5 sm:py-6" data-reveal>
                <span class="font-mono text-[10px] tabular-nums text-white/55">06</span>
                <div class="flex min-w-0 items-center gap-4">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-md border border-white/15 text-white/60">
                        <x-icon name="camera" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0">
                        <h3 class="truncate font-display text-2xl text-white">{{ tone('home.camera.title') }}</h3>
                        <p class="mt-0.5 truncate text-xs leading-relaxed text-white/55">{{ tone('home.camera.text') }}</p>
                    </div>
                </div>
                <span class="hidden font-mono text-[10px] text-white/55 sm:block">{{ tone('home.camera.tag') }}</span>
                <span class="grid h-8 w-8 place-items-center rounded-md border border-white/20 text-white/60">
                    <x-icon name="camera" class="h-4 w-4" />
                </span>
            </div>
        </div>
    </section>

    <section id="diagnostics" class="bg-inverse text-white">
        <div class="mx-auto max-w-[1280px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
            <div class="grid gap-12 lg:grid-cols-[0.78fr_1.22fr] lg:gap-20">
                <div data-reveal>
                    <p class="font-mono text-[11px] text-white/55">03 / 06</p>
                    <h2 class="mt-3 font-display text-4xl leading-[1.02] text-white sm:text-5xl">{{ tone('home.diag.title') }}</h2>
                    <p class="mt-4 max-w-md text-sm leading-relaxed text-white/60">{{ tone('home.diag.lead') }}</p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach(['без самоотчёта', 'ключ на сервере', 'пилот и анализ заданий'] as $tag)
                            <span class="rounded-md border border-white/15 px-2.5 py-1 text-[11px] text-white/60">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-white/15">
                    @foreach([
                        ['n' => 'A', 'title' => 'Полный профиль', 'meta' => '44 задания · 25–30 мин', 'text' => 'Четыре ветви ЭИ, сцены и смеси эмоций, экспертный ключ. Максимальная глубина.'],
                        ['n' => 'B', 'title' => 'Кейсы СПО', 'meta' => '20 кейсов · 15–20 мин', 'text' => 'Практика, мастер, группа, работодатель. Ближе к реальным ситуациям.'],
                        ['n' => 'C', 'title' => 'Экспресс-ЭИ', 'meta' => '24 задания · 12–15 мин', 'text' => 'Восприятие и понимание эмоций. Быстрый срез для повторных замеров.'],
                    ] as $test)
                        <div class="grid grid-cols-[auto_1fr_auto] items-start gap-5 border-b border-white/15 py-6 sm:gap-8 sm:py-7" data-reveal>
                            <span class="font-display text-4xl leading-none text-white/35 sm:text-5xl">{{ $test['n'] }}</span>
                            <div>
                                <h3 class="font-display text-2xl text-white">{{ $test['title'] }}</h3>
                                <p class="mt-1.5 max-w-md text-xs leading-relaxed text-white/55">{{ $test['text'] }}</p>
                            </div>
                            <span class="pt-1 font-mono text-[9px] text-white/55 sm:text-[10px]">{{ $test['meta'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="principles" class="mx-auto max-w-[1280px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
        <div class="grid gap-10 lg:grid-cols-[0.78fr_1.22fr] lg:gap-20">
            <div data-reveal>
                <p class="font-mono text-[11px] text-muted">04 / 06</p>
                <h2 class="mt-3 font-display text-4xl leading-[1.02] text-ink sm:text-5xl">{{ tone('home.principles.title') }}</h2>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-muted">{{ tone('home.principles.lead') }}</p>
            </div>

            <div class="grid border-l border-t border-line sm:grid-cols-2">
                @foreach([
                    ['title' => tone('home.principles.1.title'), 'text' => tone('home.principles.1.text')],
                    ['title' => tone('home.principles.2.title'), 'text' => tone('home.principles.2.text')],
                    ['title' => tone('home.principles.3.title'), 'text' => tone('home.principles.3.text')],
                    ['title' => tone('home.principles.4.title'), 'text' => tone('home.principles.4.text')],
                ] as $index => $principle)
                    <article class="border-b border-r border-line p-6 sm:p-7" data-reveal>
                        <span class="font-mono text-[10px] tabular-nums text-muted">0{{ $index + 1 }}</span>
                        <h3 class="mt-4 font-display text-xl text-ink">{{ $principle['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $principle['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="guide" class="scroll-mt-24 border-y border-line bg-surface/50">
        <div class="mx-auto max-w-[1280px] px-5 py-20 sm:px-8 sm:py-24">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end" data-reveal>
                <div class="max-w-2xl">
                    <p class="font-mono text-[11px] text-muted">05 / 06</p>
                    <h2 class="mt-3 font-display text-4xl leading-[1.02] text-ink sm:text-5xl">{{ tone('home.guide.title') }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-muted">{{ tone('home.guide.lead') }}</p>
                </div>
                <a href="{{ auth()->check() ? route('tests.index') : route('login') }}" class="btn-primary shrink-0 px-5 py-2.5 text-xs">
                    Начать
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <div class="relative mt-10 border-t border-line pt-8">
                <span class="absolute left-0 top-0 h-px w-24 bg-brand"></span>
                <div class="grid gap-x-8 gap-y-0 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach([
                        ['n' => '01', 'title' => tone('dashboard.guide.step1.title'), 'text' => tone('dashboard.guide.step1.text')],
                        ['n' => '02', 'title' => tone('dashboard.guide.step2.title'), 'text' => tone('dashboard.guide.step2.text')],
                        ['n' => '03', 'title' => tone('dashboard.guide.step3.title'), 'text' => tone('dashboard.guide.step3.text')],
                        ['n' => '04', 'title' => tone('dashboard.guide.step4.title'), 'text' => tone('dashboard.guide.step4.text')],
                        ['n' => '05', 'title' => tone('dashboard.guide.step5.title'), 'text' => tone('dashboard.guide.step5.text')],
                        ['n' => '06', 'title' => tone('dashboard.guide.step6.title'), 'text' => tone('dashboard.guide.step6.text')],
                    ] as $step)
                        <div class="border-b border-line py-5" data-reveal>
                            <span class="font-mono text-[10px] tabular-nums text-muted">{{ $step['n'] }}</span>
                            <h3 class="mt-3 text-sm font-medium text-ink">{{ $step['title'] }}</h3>
                            <p class="mt-1.5 text-xs leading-relaxed text-muted">{{ $step['text'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <p class="mt-5 font-mono text-[10px] text-muted">{{ tone('home.guide.note') }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-[1280px] px-5 py-20 sm:px-8 sm:py-28">
        <div class="relative overflow-hidden rounded-[1.25rem] bg-inverse px-6 py-14 text-white sm:px-12 sm:py-20" data-reveal>
            <span class="absolute right-8 top-8 hidden h-10 w-10 place-items-center rounded-md border border-white/15 text-white/40 sm:grid">
                <x-icon name="arrow-up-right" class="h-4 w-4" />
            </span>
            <div class="max-w-2xl">
                <p class="font-mono text-[11px] text-white/55">06 / 06</p>
                <h2 class="mt-3 font-display text-4xl leading-[1.02] text-white sm:text-5xl">{{ tone('home.cta.title') }}</h2>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-white/60">{{ tone('home.cta.lead') }}</p>
                <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('login') }}" class="inline-flex h-11 items-center justify-center gap-2 rounded-[0.625rem] bg-[#f3eee4] px-5 text-sm font-medium text-[#1a1814] transition-colors hover:bg-brand hover:text-white">
                        {{ tone('home.cta.button') }}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="#modules" class="inline-flex h-11 items-center justify-center rounded-[0.625rem] border border-white/20 px-5 text-sm font-medium text-white/80 transition-colors hover:border-white/40 hover:text-white">
                        {{ tone('home.cta.secondary') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-line bg-surface/30">
    <div class="mx-auto max-w-[1280px] px-5 py-12 sm:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.2fr_0.8fr_0.8fr]">
            <div>
                <x-logo />
                <p class="mt-4 max-w-xs text-xs leading-relaxed text-muted">Практикум по эмоциональному интеллекту и мотивации для студентов СПО. Педагогический инструмент, а не психологическая диагностика.</p>
            </div>
            <div>
                <p class="text-[11px] font-medium text-muted">Разделы</p>
                <div class="mt-3 grid gap-2 text-xs font-medium">
                    <a href="#how" class="text-ink-soft transition-colors hover:text-ink">Как устроено</a>
                    <a href="#modules" class="text-ink-soft transition-colors hover:text-ink">Модули</a>
                    <a href="#diagnostics" class="text-ink-soft transition-colors hover:text-ink">Диагностика</a>
                    <a href="#guide" class="text-ink-soft transition-colors hover:text-ink">Маршрут</a>
                </div>
            </div>
            <div>
                <p class="text-[11px] font-medium text-muted">Документы</p>
                <div class="mt-3 grid gap-2 text-xs font-medium">
                    <a href="{{ route('privacy') }}" class="text-ink-soft transition-colors hover:text-ink">Политика обработки данных</a>
                    <a href="{{ route('credits') }}" class="text-ink-soft transition-colors hover:text-ink">Фото и лицензии</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-ink-soft transition-colors hover:text-ink">Личный кабинет</a>
                    @else
                        <a href="{{ route('login') }}" class="text-ink-soft transition-colors hover:text-ink">Вход</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="mt-10 flex flex-col gap-3 border-t border-line pt-5 font-mono text-[9px] text-muted sm:flex-row sm:items-center sm:justify-between">
            <div class="flex items-center gap-1">
                <span>© {{ date('Y') }} Вектор</span>
                <x-easter-star :egg="1" />
            </div>
            <div class="flex flex-wrap gap-4">
                <span>Данные — на российском хостинге</span>
                <span>Сделано для СПО</span>
            </div>
        </div>
    </div>
</footer>

@if(app()->isLocal())
    @if(request()->boolean('preview'))
        <style>
            [data-reveal] { opacity: 1 !important; transform: none !important; transition: none !important; }
        </style>
    @endif
    <script nonce="{{ request()->attributes->get('csp_nonce') }}">
        (() => {
            const section = new URLSearchParams(window.location.search).get('scroll');

            if (!section) {
                return;
            }

            document.documentElement.style.scrollBehavior = 'auto';
            requestAnimationFrame(() => {
                document.getElementById(section)?.scrollIntoView({ block: 'start' });
            });
        })();
    </script>
@endif
<x-preference-modal />
</body>
</html>
