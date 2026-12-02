<x-app-layout title="Learning Hub">
    <div class="flex min-h-screen items-center justify-center px-6 py-12">
        <div class="w-full max-w-3xl">
            <header class="mb-10 text-center">
                <p class="mb-3 text-sm font-semibold tracking-widest text-indigo-600 uppercase dark:text-indigo-400">
                    Learning Hub
                </p>
                <h1 class="text-3xl font-bold tracking-tight sm:text-4xl">
                    What would you like to work on?
                </h1>
                <p class="mt-3 text-slate-600 dark:text-slate-400">
                    Choose a section to get started.
                </p>
            </header>

            <div class="grid gap-6 sm:grid-cols-2">
                <a
                    href="{{ route('learning-notes.index') }}"
                    class="group flex min-h-64 flex-col items-start gap-5 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-indigo-500"
                >
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-indigo-100 text-indigo-600 dark:bg-indigo-500/15 dark:text-indigo-400">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20" />
                            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z" />
                            <path d="M9 7h7M9 11h5" />
                        </svg>
                    </span>

                    <span class="flex flex-col">
                        <span class="text-2xl font-semibold">Learning Notes</span>
                        <span class="mt-2 text-slate-600 dark:text-slate-400">
                            Capture, review, and organize everything you learn.
                        </span>
                    </span>

                    <span class="mt-auto inline-flex items-center gap-2 text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                        Open notes
                        <svg class="size-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </span>
                </a>

                <a
                    href="{{ route('sectors.index') }}"
                    class="group flex min-h-64 flex-col items-start gap-5 rounded-3xl border border-slate-200 bg-white p-8 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-emerald-300 hover:shadow-xl focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 focus-visible:ring-offset-2 dark:border-slate-800 dark:bg-slate-900 dark:hover:border-emerald-500"
                >
                    <span class="flex size-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600 dark:bg-emerald-500/15 dark:text-emerald-400">
                        <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5" />
                            <rect x="14" y="3" width="7" height="7" rx="1.5" />
                            <rect x="3" y="14" width="7" height="7" rx="1.5" />
                            <rect x="14" y="14" width="7" height="7" rx="1.5" />
                        </svg>
                    </span>

                    <span class="flex flex-col">
                        <span class="text-2xl font-semibold">Sectors</span>
                        <span class="mt-2 text-slate-600 dark:text-slate-400">
                            Group your learning into topics and areas of focus.
                        </span>
                    </span>

                    <span class="mt-auto inline-flex items-center gap-2 text-sm font-semibold text-emerald-600 dark:text-emerald-400">
                        Browse sectors
                        <svg class="size-4 transition-transform group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
