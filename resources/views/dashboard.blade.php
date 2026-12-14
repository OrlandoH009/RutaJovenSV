<x-app-layout width="max-w-6xl">
    <x-slot name="header">
        <h2 data-animate="words" class="display text-3xl sm:text-4xl">Hola, {{ auth()->user()->name }} 👋</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <x-flash-success :message="session('status')" data-animate="hero" />
            @endif

            @unless ($questionnaireComplete)
                <div data-animate="hero" class="cta-glow bg-emerald-600 text-white p-6 rounded-xl flex items-center justify-between flex-wrap gap-4">
                    <div class="relative z-10">
                        <h3 class="font-semibold text-lg">Completa tu cuestionario de intereses</h3>
                        <p class="text-emerald-50 text-sm mt-1">Has respondido {{ $answeredQuestions }} de {{ $totalQuestions }} preguntas.</p>
                        <div class="mt-3 h-2 w-56 max-w-full overflow-hidden rounded-full bg-white/25">
                            <div data-bar="{{ $totalQuestions > 0 ? round($answeredQuestions / $totalQuestions * 100) : 0 }}" class="h-2 rounded-full bg-white" style="width: 0%"></div>
                        </div>
                    </div>
                    <a href="{{ route('questionnaire.show') }}" class="relative z-10 px-5 py-2 bg-white text-emerald-700 rounded-md font-semibold transition duration-300 hover:bg-emerald-50 hover:scale-105 hover:shadow-lg">
                        Continuar
                    </a>
                </div>
            @endunless

            <section>
                <h3 class="mb-3 font-semibold text-gray-900 dark:text-slate-100">Tu camino</h3>
                <ol class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($steps as $step)
                        <li data-animate="up" data-animate-group="steps">
                            <a href="{{ route($step['route']) }}" class="card-hover flex h-full items-start gap-3 rounded-xl border bg-white p-5 shadow-sm dark:bg-slate-800 {{ $step['done'] ? 'border-emerald-200 dark:border-emerald-900' : 'border-gray-100 dark:border-slate-700' }}">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm font-semibold {{ $step['done'] ? 'bg-emerald-600 text-white' : 'bg-gray-100 text-gray-500 dark:bg-slate-700 dark:text-slate-300' }}">
                                    @if ($step['done']) ✓ @else {{ $loop->iteration }} @endif
                                </span>
                                <span class="min-w-0">
                                    <span class="block font-medium text-gray-900 dark:text-slate-100">{{ $step['title'] }}</span>
                                    <span class="block text-sm text-gray-500 dark:text-slate-400">{{ $step['status'] }}</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </section>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <div class="lg:col-span-2 space-y-6">
                    <div data-animate="up" data-animate-group="dashboard-cards" class="card-hover bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-slate-100">Tu perfil de intereses</h3>
                            <a href="{{ route('interest-profile.show') }}" class="text-sm text-emerald-700 dark:text-emerald-400 hover:underline">Ver completo</a>
                        </div>

                        @if ($profile)
                            <div class="space-y-3">
                                @foreach (array_slice($profile->scores, 0, 4, true) as $key => $score)
                                    <div data-animate="up" data-animate-group="profile-rows">
                                        <div class="flex justify-between text-sm mb-1">
                                            <span class="text-gray-700 dark:text-slate-300">{{ $labels[$key] ?? $key }}</span>
                                            <span class="text-gray-500 dark:text-slate-400"><span data-counter="{{ $score }}" data-counter-suffix="%">0%</span></span>
                                        </div>
                                        <div class="w-full bg-gray-100 dark:bg-slate-700 rounded-full h-2.5 overflow-hidden">
                                            <div data-bar="{{ $score }}" class="bg-gradient-to-r from-emerald-500 via-teal-500 to-emerald-400 h-2.5 rounded-full" style="width: 0%"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500 dark:text-slate-400">Aún no tienes un perfil de intereses. Completa el cuestionario para generarlo.</p>
                        @endif
                    </div>

                    <div data-animate="up" data-animate-group="dashboard-cards" class="card-hover bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-gray-900 dark:text-slate-100">Carreras guardadas</h3>
                            <a href="{{ route('favorites.index') }}" class="text-sm text-emerald-700 dark:text-emerald-400 hover:underline">Ver todas →</a>
                        </div>

                        @forelse ($savedCareers as $saved)
                            <div data-animate="up" data-animate-group="saved-rows" class="flex items-center gap-2 border-b py-2 last:border-0 border-gray-100 dark:border-slate-700/60">
                                <a href="{{ route('careers.show', $saved->career) }}" class="group flex min-w-0 flex-1 flex-wrap items-center justify-between gap-1 rounded-lg px-2 py-1 transition-colors duration-200 hover:bg-emerald-50/70 dark:hover:bg-emerald-950/20">
                                    <span class="text-gray-800 transition-transform duration-200 group-hover:translate-x-1 dark:text-slate-200">{{ $saved->career->name }}</span>
                                    <span class="text-xs text-gray-400 dark:text-slate-500">{{ $saved->career->academicArea?->name }}</span>
                                </a>
                                <x-like-button :action="route('favorites.careers.toggle', $saved->career)" :liked="true" />
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 dark:text-slate-400">No has guardado carreras todavía.</p>
                        @endforelse
                    </div>
                </div>

                <div data-animate="up" data-animate-group="dashboard-cards" class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm self-start">
                    <h3 class="font-semibold text-gray-900 dark:text-slate-100 mb-3">Herramientas</h3>
                    <div class="space-y-1">
                        @foreach ([
                            ['compare.index', '⚖️', 'Comparador', 'Pon carreras lado a lado'],
                            ['cost-simulator.show', '💰', 'Simulador de costos', 'Calcula cuánto te costaría estudiar'],
                            ['calendar.index', '📅', 'Calendario', 'Fechas de admisión y becas'],
                            ['institutions.index', '🏛️', 'Instituciones', 'Dónde estudiar cada carrera'],
                        ] as [$toolRoute, $icon, $title, $desc])
                            <a href="{{ route($toolRoute) }}" class="flex items-center gap-3 rounded-lg p-2 transition hover:bg-emerald-50 dark:hover:bg-slate-700/60">
                                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-lg ring-1 ring-emerald-100 dark:bg-emerald-950/40 dark:ring-emerald-900">{{ $icon }}</span>
                                <span class="min-w-0">
                                    <span class="block text-sm font-medium text-gray-900 dark:text-slate-100">{{ $title }}</span>
                                    <span class="block truncate text-xs text-gray-500 dark:text-slate-400">{{ $desc }}</span>
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
