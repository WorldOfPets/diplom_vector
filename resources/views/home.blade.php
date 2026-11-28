@php
    $theme = \App\Support\Preferences::theme();
    $tone = \App\Support\Preferences::tone();
    $heroPhoto = \App\Support\PhotoLibrary::get('media/photos/hero-campus.jpg');
    $quotePhoto = \App\Support\PhotoLibrary::get('media/photos/students-smiling.jpg');
    $siteUrl = url('/');
    $siteDescription = '«Вектор» — цифровой тренажёр эмоционального интеллекта и мотивации для студентов СПО: диагностика ЭИ, '.$trainerCount.' интерактивных упражнений, 18 презентаций теории, дневник эмоций и сертификат.';
    $structuredData = [
        '@context' => 'https://schema.org',
        '@graph' => [
            [
                '@type' => 'EducationalOrganization',
                '@id' => $siteUrl.'#organization',
                'name' => 'Вектор',
                'url' => $siteUrl,
                'logo' => asset('app-icons/icon-512.png'),
                'description' => 'Цифровой тренажёр эмоционального интеллекта и мотивации для студентов среднего профессионального образования.',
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
    $marquee = ['эмоции — это данные', 'внимание', 'выбор', 'практика', 'динамика', 'без ярлыков'];
@endphp
<!DOCTYPE html>
<html lang="ru" class="h-full scroll-smooth" data-theme="{{ $theme }}" data-tone="{{ $tone }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="{{ $theme === 'dark' ? '#08090b' : '#f6f5f0' }}">
    <script nonce="{{ request()->attributes->get('csp_nonce') }}">document.documentElement.classList.add('js');</script>
    <x-seo
        title="Тренажёр эмоционального интеллекта для студентов СПО"
        :description="$siteDescription"
        image="media/photos/hero-campus.jpg"
        :image-width="1778"
        :image-height="1000"
        robots="index,follow"
        :json-ld="$structuredData"
    />
    @include('partials.pwa-head')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full overflow-x-hidden bg-paper text-ink">
<a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[100] focus:rounded-full focus:bg-ink focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-paper">
    К содержанию
</a>

<header
    class="fixed inset-x-0 top-0 z-50 pt-[env(safe-area-inset-top)] transition-colors duration-300"
    x-data="{ scrolled: false, menu: false }"
    @scroll.window="scrolled = window.scrollY > 12"
    :class="scrolled || menu ? 'border-b border-line bg-paper/90 backdrop-blur-xl' : 'border-b border-transparent'"
>
    <div class="mx-auto flex h-16 max-w-[1440px] items-center justify-between px-5 sm:px-8 lg:h-[72px]">
        <x-logo />

        <nav class="hidden items-center gap-8 font-mono text-[10px] uppercase tracking-[0.18em] text-muted lg:flex" aria-label="Разделы страницы">
            <a href="#how" class="transition hover:text-ink"><span class="mr-1.5 text-muted">02</span>Как работает</a>
            <a href="#modules" class="transition hover:text-ink"><span class="mr-1.5 text-muted">03</span>Модули</a>
            <a href="#diagnostics" class="transition hover:text-ink"><span class="mr-1.5 text-muted">04</span>Диагностика</a>
            <a href="#guide" class="transition hover:text-ink"><span class="mr-1.5 text-muted">06</span>Маршрут</a>
        </nav>

        <div class="flex items-center gap-2">
            <div class="hidden sm:block">
                <x-install-app variant="header" />
            </div>
            @auth
                <a href="{{ route('dashboard') }}" class="group inline-flex h-10 items-center gap-3 rounded-full border border-ink/15 pl-5 pr-1 text-xs font-semibold transition hover:border-ink/30">
                    В кабинет
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-ink text-paper transition group-hover:bg-brand group-hover:text-white">
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </span>
                </a>
            @else
                <a href="{{ route('login') }}" class="group inline-flex h-10 items-center gap-3 rounded-full border border-ink/15 pl-5 pr-1 text-xs font-semibold transition hover:border-ink/30">
                    Войти
                    <span class="grid h-8 w-8 place-items-center rounded-full bg-ink text-paper transition group-hover:bg-brand group-hover:text-white">
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </span>
                </a>
            @endauth

            <button type="button" @click="menu = !menu" class="grid h-10 w-10 place-items-center rounded-full border border-line text-ink lg:hidden" :aria-expanded="menu.toString()" aria-label="Меню">
                <x-icon name="menu" x-show="!menu" class="h-4 w-4" />
                <x-icon name="close" x-show="menu" x-cloak class="h-4 w-4" />
            </button>
        </div>
    </div>

    <div x-show="menu" x-cloak x-transition.opacity class="border-t border-line bg-paper px-5 py-4 lg:hidden">
        <nav class="grid gap-1" aria-label="Мобильная навигация">
            @foreach([['#how', '01', 'Как работает'], ['#modules', '02', 'Модули'], ['#diagnostics', '03', 'Диагностика'], ['#principles', '04', 'Принципы'], ['#guide', '05', 'Маршрут']] as [$href, $number, $label])
                <a href="{{ $href }}" @click="menu = false" class="flex items-center justify-between rounded-xl px-3 py-3 text-sm font-semibold text-ink-soft transition hover:bg-surface">
                    <span>{{ $label }}</span>
                    <span class="font-mono text-[10px] text-muted">{{ $number }}</span>
                </a>
            @endforeach
        </nav>
    </div>
</header>

<main id="main" class="pt-16 lg:pt-[72px]">
    <section class="relative mx-auto max-w-[1440px] px-5 pb-14 pt-12 sm:px-8 sm:pt-16 lg:pb-24 lg:pt-20">
        <div class="grid gap-12 lg:grid-cols-[1.22fr_0.78fr] lg:items-center lg:gap-10">
            <div>
                <div class="flex flex-wrap items-center gap-3 font-mono text-[10px] uppercase tracking-[0.2em] text-muted" data-reveal>
                    <span class="flex items-center gap-2">
                        <span class="vk-dot h-1.5 w-1.5 rounded-full bg-brand"></span>
                        {{ tone('home.hero.badge') }}
                    </span>
                    <span class="h-px w-8 bg-line"></span>
                    <span>01 / 06</span>
                </div>

                <h1 class="mt-7 text-balance text-[clamp(3rem,11.5vw,8.6rem)] font-extrabold leading-[0.9] tracking-[-0.06em] text-ink" data-reveal>
                    {{ tone('home.hero.title_lead') }}<br>
                    <span class="font-serif-display font-normal italic tracking-[-0.035em] text-brand">{{ tone('home.hero.title_accent') }}</span>
                </h1>

                <div class="mt-8 grid gap-8 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-end" data-reveal>
                    <p class="max-w-lg text-base leading-relaxed text-ink-soft sm:text-lg">
                        {{ tone('home.hero.lead') }}
                    </p>
                    <div class="flex flex-col items-start gap-2 sm:items-end">
                        <a href="{{ route('login') }}" class="btn-primary h-12 px-6">
                            {{ tone('home.hero.cta') }}
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                        <a href="#how" class="inline-flex items-center gap-2 px-1 py-2 text-xs font-semibold text-muted transition hover:text-ink">
                            {{ tone('home.hero.secondary') }}
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>
            </div>

            <div class="relative" data-reveal="scale">
                <div class="relative overflow-hidden rounded-[1.75rem] border border-line bg-paper-deep">
                    <x-photo path="media/photos/hero-campus.jpg" credit="none" class="aspect-[4/5] w-full sm:aspect-[16/11] lg:aspect-[4/5]" img-class="h-full w-full object-cover" loading="eager" />
                    <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/55 via-transparent to-transparent"></div>
                    <div class="absolute left-4 top-4 flex items-center gap-2 rounded-full border border-white/25 bg-ink/25 px-3 py-1.5 font-mono text-[9px] uppercase tracking-[0.16em] text-white/90 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-mint"></span>
                        пространство / 2026
                    </div>
                    <div class="absolute inset-x-4 bottom-4 flex items-end justify-between gap-3 text-white">
                        <p class="max-w-[15rem] text-sm font-semibold leading-snug">Эмоции — это информация.<br>Учимся её замечать.</p>
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full border border-white/25 bg-white/10 backdrop-blur">
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </span>
                    </div>
                </div>

                <div class="mt-3 grid grid-cols-2 gap-px overflow-hidden rounded-2xl border border-line bg-line sm:grid-cols-4">
                    @foreach([
                        ['value' => str_pad((string) $moduleCount, 2, '0', STR_PAD_LEFT), 'label' => 'модулей'],
                        ['value' => $trainerCount, 'label' => 'тренажёров'],
                        ['value' => $eiFormatsCount, 'label' => 'формата ЭИ'],
                        ['value' => '18', 'label' => 'презентаций'],
                    ] as $stat)
                        <div class="bg-paper px-3 py-3.5">
                            <p class="text-2xl font-extrabold tracking-tight">{{ $stat['value'] }}</p>
                            <p class="mt-0.5 font-mono text-[9px] uppercase tracking-[0.12em] text-muted">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="overflow-hidden border-y border-line py-3.5">
        <div class="vk-marquee flex w-max items-center gap-7 font-mono text-[10px] uppercase tracking-[0.26em] text-muted">
            @foreach([1, 2] as $pass)
                <div class="flex shrink-0 items-center gap-7" @if($pass === 2) aria-hidden="true" @endif>
                    @foreach($marquee as $index => $word)
                        <span class="flex items-center gap-7">
                            {{ $word }}
                            <span class="text-amber">✦</span>
                        </span>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <section id="how" class="mx-auto max-w-[1440px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
        <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
            <div data-reveal>
                <p class="section-eyebrow">02 — как это работает</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-[0.98] tracking-[-0.045em] sm:text-5xl">
                    Три шага,<br>а не «пройдите курс»
                </h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-muted">
                    {{ tone('home.how.lead') }}
                </p>
                <a href="#modules" class="mt-6 inline-flex items-center gap-2 text-xs font-bold text-ink transition hover:text-brand">
                    Посмотреть, что внутри
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <div class="border-t border-line">
                @foreach([
                    ['n' => '01', 'icon' => 'chart', 'title' => tone('home.how.step1.title'), 'text' => tone('home.how.step1.text')],
                    ['n' => '02', 'icon' => 'target', 'title' => tone('home.how.step2.title'), 'text' => tone('home.how.step2.text')],
                    ['n' => '03', 'icon' => 'sparkles', 'title' => tone('home.how.step3.title'), 'text' => tone('home.how.step3.text')],
                ] as $step)
                    <article class="group grid grid-cols-[auto_1fr] items-start gap-5 border-b border-line py-7 sm:grid-cols-[64px_1fr_auto] sm:items-center sm:gap-8" data-reveal>
                        <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-muted">{{ $step['n'] }}</span>
                        <div>
                            <h3 class="text-xl font-extrabold tracking-[-0.02em] sm:text-2xl">{{ \Illuminate\Support\Str::after($step['title'], '. ') }}</h3>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-muted">{{ $step['text'] }}</p>
                        </div>
                        <span class="hidden h-12 w-12 place-items-center rounded-full border border-line text-muted transition group-hover:border-ink/20 group-hover:text-brand sm:grid">
                            <x-icon :name="$step['icon']" class="h-4 w-4" />
                        </span>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="relative overflow-hidden border-y border-line">
        <x-photo path="media/photos/students-smiling.jpg" credit="none" class="h-[58vh] min-h-[420px] w-full sm:h-[64vh]" img-class="h-full w-full object-cover" />
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-t from-ink/85 via-ink/25 to-ink/10"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto max-w-[1440px] px-5 pb-10 sm:px-8 sm:pb-14">
            <p class="max-w-4xl font-serif-display text-2xl leading-[1.15] text-white sm:text-4xl lg:text-5xl" data-reveal>
                {{ tone('home.quote') }}
            </p>
            <div class="mt-5 flex flex-wrap items-center gap-3 font-mono text-[9px] uppercase tracking-[0.16em] text-white/60">
                <span>Вектор / манифест</span>
                <span class="h-px w-8 bg-white/25"></span>
                @if($quotePhoto)
                    <a href="{{ $quotePhoto['author_url'] }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">Фото: {{ $quotePhoto['author'] }}</a>
                    <span>/</span>
                    <a href="{{ $quotePhoto['source_url'] }}" target="_blank" rel="noopener noreferrer" class="transition hover:text-white">{{ $quotePhoto['source'] }}</a>
                @endif
            </div>
        </div>
    </section>

    <section id="modules" class="mx-auto max-w-[1440px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
        <div class="flex flex-col justify-between gap-6 sm:flex-row sm:items-end" data-reveal>
            <div class="max-w-2xl">
                <p class="section-eyebrow">03 — пять модулей</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-[0.98] tracking-[-0.045em] sm:text-5xl">{{ tone('home.modules.title') }}</h2>
                <p class="mt-5 max-w-lg text-sm leading-relaxed text-muted">{{ tone('home.modules.lead') }}</p>
            </div>
            <a href="{{ route('login') }}" class="btn-secondary shrink-0 px-5 py-3 text-xs">
                {{ tone('home.modules.cta') }}
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
            </a>
        </div>

        <div class="mt-10 border-t border-line">
            @foreach($modules as $module)
                <a href="{{ route('login') }}" class="group grid grid-cols-[auto_1fr_auto] items-center gap-4 border-b border-line py-5 transition hover:bg-surface/50 sm:grid-cols-[56px_1fr_auto_auto] sm:gap-6 sm:py-6" data-reveal>
                    <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-muted">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <div class="flex min-w-0 items-center gap-4">
                        <div class="hidden h-14 w-20 shrink-0 overflow-hidden rounded-xl border border-line sm:block">
                            <x-photo :path="$module->cover_path" credit="none" class="h-full" img-class="h-full w-full object-cover transition duration-700 group-hover:scale-[1.06]" />
                        </div>
                        <div class="min-w-0">
                            <h3 class="truncate text-xl font-extrabold tracking-[-0.025em] transition group-hover:text-brand sm:text-2xl">{{ $module->title }}</h3>
                            <p class="mt-0.5 truncate text-xs leading-relaxed text-muted">{{ $module->subtitle }}</p>
                        </div>
                    </div>
                    <span class="hidden font-mono text-[10px] uppercase tracking-[0.12em] text-muted sm:block">{{ $module->trainers_count }} упражнений</span>
                    <span class="grid h-10 w-10 place-items-center rounded-full border border-line text-muted transition group-hover:border-ink group-hover:bg-ink group-hover:text-paper">
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </span>
                </a>
            @endforeach

            <div class="grid grid-cols-[auto_1fr_auto] items-center gap-4 border-b border-line bg-ink px-4 py-5 text-paper sm:grid-cols-[56px_1fr_auto_auto] sm:gap-6 sm:px-5 sm:py-6" data-reveal>
                <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-white/60">06</span>
                <div class="flex min-w-0 items-center gap-4">
                    <div class="hidden h-14 w-20 shrink-0 overflow-hidden rounded-xl border border-white/15 sm:block">
                        <x-photo path="media/photos/portrait-neutral.jpg" credit="none" class="h-full" img-class="h-full w-full object-cover opacity-70" />
                    </div>
                    <div class="min-w-0">
                        <h3 class="truncate text-xl font-extrabold tracking-[-0.025em] sm:text-2xl">{{ tone('home.camera.title') }}</h3>
                        <p class="mt-0.5 truncate text-xs leading-relaxed text-white/55">{{ tone('home.camera.text') }}</p>
                    </div>
                </div>
                <span class="hidden font-mono text-[10px] uppercase tracking-[0.12em] text-white/60 sm:block">{{ tone('home.camera.tag') }}</span>
                <span class="grid h-10 w-10 place-items-center rounded-full border border-white/20 text-white/70">
                    <x-icon name="camera" class="h-4 w-4" />
                </span>
            </div>
        </div>
    </section>

    <section id="diagnostics" class="bg-ink text-paper">
        <div class="mx-auto max-w-[1440px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
            <div class="grid gap-12 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
                <div data-reveal>
                    <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-white/60">04 — диагностика</p>
                    <h2 class="mt-4 text-4xl font-extrabold leading-[0.98] tracking-[-0.045em] sm:text-5xl">{{ tone('home.diag.title') }}</h2>
                    <p class="mt-5 max-w-md text-sm leading-relaxed text-white/60">{{ tone('home.diag.lead') }}</p>
                    <div class="mt-6 flex flex-wrap gap-2">
                        @foreach(['без самоотчёта', 'ключ на сервере', 'пилот и анализ заданий'] as $tag)
                            <span class="rounded-full border border-white/15 px-3 py-1.5 font-mono text-[9px] uppercase tracking-[0.12em] text-white/60">{{ $tag }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-white/15">
                    @foreach([
                        ['n' => 'A', 'title' => 'Полный профиль', 'meta' => '44 задания · 25–30 мин', 'text' => 'Четыре ветви ЭИ, сцены и смеси эмоций, экспертный ключ. Максимальная глубина.'],
                        ['n' => 'B', 'title' => 'Кейсы СПО', 'meta' => '20 кейсов · 15–20 мин', 'text' => 'Практика, мастер, группа, работодатель. Ближе к реальным ситуациям.'],
                        ['n' => 'C', 'title' => 'Экспресс-ЭИ', 'meta' => '24 задания · 12–15 мин', 'text' => 'Восприятие и понимание эмоций. Быстрый срез для повторных замеров.'],
                    ] as $test)
                        <div class="group grid grid-cols-[auto_1fr_auto] items-start gap-5 border-b border-white/15 py-6 sm:gap-8 sm:py-7" data-reveal>
                            <span class="font-serif-display text-4xl italic leading-none text-white/35 transition group-hover:text-amber sm:text-5xl">{{ $test['n'] }}</span>
                            <div>
                                <h3 class="text-xl font-extrabold sm:text-2xl">{{ $test['title'] }}</h3>
                                <p class="mt-1 max-w-md text-xs leading-relaxed text-white/55">{{ $test['text'] }}</p>
                            </div>
                            <span class="pt-1 font-mono text-[9px] uppercase tracking-[0.1em] text-white/60 sm:text-[10px]">{{ $test['meta'] }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <section id="principles" class="mx-auto max-w-[1440px] scroll-mt-24 px-5 py-20 sm:px-8 sm:py-28">
        <div class="grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:gap-20">
            <div data-reveal>
                <p class="section-eyebrow">05 — принципы</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-[0.98] tracking-[-0.045em] sm:text-5xl">{{ tone('home.principles.title') }}</h2>
                <p class="mt-5 max-w-md text-sm leading-relaxed text-muted">{{ tone('home.principles.lead') }}</p>
            </div>

            <div class="grid border-l border-t border-line sm:grid-cols-2">
                @foreach([
                    ['icon' => 'shield', 'title' => tone('home.principles.1.title'), 'text' => tone('home.principles.1.text')],
                    ['icon' => 'target', 'title' => tone('home.principles.2.title'), 'text' => tone('home.principles.2.text')],
                    ['icon' => 'camera', 'title' => tone('home.principles.3.title'), 'text' => tone('home.principles.3.text')],
                    ['icon' => 'sparkles', 'title' => tone('home.principles.4.title'), 'text' => tone('home.principles.4.text')],
                ] as $index => $principle)
                    <article class="border-b border-r border-line p-6 sm:p-7" data-reveal>
                        <div class="flex items-center justify-between">
                            <x-icon :name="$principle['icon']" class="h-5 w-5 text-brand" />
                            <span class="font-mono text-[9px] uppercase tracking-[0.16em] text-muted">0{{ $index + 1 }}</span>
                        </div>
                        <h3 class="mt-5 text-base font-extrabold">{{ $principle['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $principle['text'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="guide" class="scroll-mt-24 border-y border-line bg-surface/40">
        <div class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 sm:py-24">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end" data-reveal>
                <div class="max-w-2xl">
                    <p class="section-eyebrow">06 — маршрут</p>
                    <h2 class="mt-4 text-3xl font-extrabold tracking-[-0.04em] sm:text-4xl">{{ tone('home.guide.title') }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-muted">{{ tone('home.guide.lead') }}</p>
                </div>
                <a href="{{ auth()->check() ? route('tests.index') : route('login') }}" class="btn-primary shrink-0 px-5 py-3 text-xs">
                    Начать
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <div class="mt-10 grid gap-x-8 gap-y-0 border-t border-line sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    ['n' => '01', 'title' => tone('dashboard.guide.step1.title'), 'text' => tone('dashboard.guide.step1.text')],
                    ['n' => '02', 'title' => tone('dashboard.guide.step2.title'), 'text' => tone('dashboard.guide.step2.text')],
                    ['n' => '03', 'title' => tone('dashboard.guide.step3.title'), 'text' => tone('dashboard.guide.step3.text')],
                    ['n' => '04', 'title' => tone('dashboard.guide.step4.title'), 'text' => tone('dashboard.guide.step4.text')],
                    ['n' => '05', 'title' => tone('dashboard.guide.step5.title'), 'text' => tone('dashboard.guide.step5.text')],
                    ['n' => '06', 'title' => tone('dashboard.guide.step6.title'), 'text' => tone('dashboard.guide.step6.text')],
                ] as $step)
                    <div class="border-b border-line py-6" data-reveal>
                        <div class="flex items-center gap-3">
                            <span class="font-mono text-[10px] uppercase tracking-[0.16em] text-muted">{{ $step['n'] }}</span>
                            <span class="h-px flex-1 bg-line"></span>
                        </div>
                        <h3 class="mt-4 text-sm font-extrabold">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-xs leading-relaxed text-muted">{{ $step['text'] }}</p>
                    </div>
                @endforeach
            </div>
            <p class="mt-5 font-mono text-[9px] uppercase tracking-[0.14em] text-muted">{{ tone('home.guide.note') }}</p>
        </div>
    </section>

    <section class="mx-auto max-w-[1440px] px-5 py-20 sm:px-8 sm:py-28">
        <div class="relative overflow-hidden rounded-[2rem] bg-ink px-6 py-14 text-paper sm:px-12 sm:py-20" data-reveal>
            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 right-1/3 h-72 w-72 rounded-full border border-white/10"></div>
            <div class="relative max-w-3xl">
                <p class="font-mono text-[10px] uppercase tracking-[0.22em] text-white/60">{{ tone('home.cta.eyebrow') }}</p>
                <h2 class="mt-4 text-4xl font-extrabold leading-[0.98] tracking-[-0.045em] sm:text-5xl">{{ tone('home.cta.title') }}</h2>
                <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/60">{{ tone('home.cta.lead') }}</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('login') }}" class="inline-flex h-12 items-center justify-center gap-2 rounded-full bg-paper px-6 text-sm font-bold text-ink transition hover:bg-brand hover:text-white">
                        {{ tone('home.cta.button') }}
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                    <a href="#modules" class="inline-flex h-12 items-center justify-center rounded-full border border-white/20 px-6 text-sm font-semibold text-white/80 transition hover:border-white/40 hover:text-white">
                        {{ tone('home.cta.secondary') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>

<footer class="border-t border-line bg-surface/30">
    <div class="mx-auto max-w-[1440px] px-5 py-12 sm:px-8">
        <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-[1.2fr_0.8fr_0.8fr]">
            <div>
                <x-logo />
                <p class="mt-4 max-w-xs text-xs leading-relaxed text-muted">Цифровой тренажёр мотивации и эмоционального интеллекта для студентов СПО. Педагогический инструмент, а не психологическая диагностика.</p>
            </div>
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-muted">Разделы</p>
                <div class="mt-3 grid gap-2 text-xs font-semibold">
                    <a href="#how" class="text-ink-soft transition hover:text-ink">Как работает</a>
                    <a href="#modules" class="text-ink-soft transition hover:text-ink">Модули</a>
                    <a href="#diagnostics" class="text-ink-soft transition hover:text-ink">Диагностика</a>
                    <a href="#guide" class="text-ink-soft transition hover:text-ink">Маршрут</a>
                </div>
            </div>
            <div>
                <p class="font-mono text-[9px] uppercase tracking-[0.18em] text-muted">Документы</p>
                <div class="mt-3 grid gap-2 text-xs font-semibold">
                    <a href="{{ route('privacy') }}" class="text-ink-soft transition hover:text-ink">Политика обработки данных</a>
                    <a href="{{ route('credits') }}" class="text-ink-soft transition hover:text-ink">Фото и лицензии</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="text-ink-soft transition hover:text-ink">Личный кабинет</a>
                    @else
                        <a href="{{ route('login') }}" class="text-ink-soft transition hover:text-ink">Вход</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="mt-10 flex flex-col gap-3 border-t border-line pt-5 font-mono text-[9px] uppercase tracking-[0.14em] text-muted sm:flex-row sm:items-center sm:justify-between">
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
