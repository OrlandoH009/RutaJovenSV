<x-app-layout width="max-w-6xl">
    <x-slot name="header">
        <x-back-link :href="route('home')" label="Volver al inicio" />
        <h2 class="display text-3xl sm:text-4xl">Panel administrativo</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            @include('admin.partials.subnav')

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm text-center">
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $counts['areas'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">Áreas académicas</div>
                </div>
                <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm text-center">
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $counts['careers'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">Carreras</div>
                </div>
                <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm text-center">
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $counts['institutions'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">Instituciones</div>
                </div>
                <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm text-center">
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $counts['questions'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">Preguntas</div>
                </div>
                <div class="bg-white dark:bg-slate-800 p-5 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm text-center">
                    <div class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">{{ $counts['users'] }}</div>
                    <div class="text-sm text-gray-500 dark:text-slate-400">Usuarios</div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-3">
                <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm lg:col-span-2">
                    <h3 class="font-semibold text-gray-900 dark:text-slate-100">Pendientes de contenido</h3>
                    <div class="mt-4 divide-y divide-gray-100 dark:divide-slate-700">
                        @foreach ($pending as $group)
                            <div class="py-3 first:pt-0 last:pb-0">
                                <div class="flex items-center justify-between gap-3">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-slate-100">{{ $group['title'] }}</div>
                                        <div class="text-xs text-gray-500 dark:text-slate-400">{{ $group['hint'] }}</div>
                                    </div>
                                    <span class="shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $group['items']->isEmpty() ? 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400' : 'bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400' }}">
                                        {{ $group['items']->isEmpty() ? 'Todo en orden' : $group['items']->count() }}
                                    </span>
                                </div>
                                @if ($group['items']->isNotEmpty())
                                    <div class="mt-2 flex flex-wrap gap-2">
                                        @foreach ($group['items'] as $item)
                                            <a href="{{ route($group['route'], $item) }}" class="rounded-lg border border-gray-200 px-2.5 py-1 text-xs text-gray-700 transition hover:border-emerald-400 hover:text-emerald-700 dark:border-slate-600 dark:text-slate-300 dark:hover:text-emerald-400">{{ $item->name ?? $item->text }}</a>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-gray-100 dark:border-slate-700 shadow-sm self-start">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold text-gray-900 dark:text-slate-100">Usuarios recientes</h3>
                        <a href="{{ route('admin.users.index') }}" class="text-sm text-emerald-700 hover:underline dark:text-emerald-400">Ver todos</a>
                    </div>
                    <ul class="mt-4 space-y-3">
                        @foreach ($recentUsers as $recentUser)
                            <li class="flex items-center justify-between gap-3 text-sm">
                                <span class="min-w-0">
                                    <span class="block truncate text-gray-900 dark:text-slate-100">{{ $recentUser->name }}</span>
                                    <span class="block truncate text-xs text-gray-500 dark:text-slate-400">{{ $recentUser->email }}</span>
                                </span>
                                <span class="shrink-0 text-xs text-gray-400 dark:text-slate-500">{{ $recentUser->created_at->diffForHumans() }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
