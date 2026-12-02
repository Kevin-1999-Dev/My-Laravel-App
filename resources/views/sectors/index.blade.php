<x-app-layout title="Sectors">
    <div class="mx-auto max-w-4xl px-6 py-12">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-emerald-600 dark:text-slate-400 dark:hover:text-emerald-400">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M11 18l-6-6 6-6" />
            </svg>
            Back to home
        </a>

        <header class="mt-8">
            <h1 class="text-3xl font-bold tracking-tight">Sectors</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-400">
                Organize your learning by sector. This section is ready to be built out.
            </p>
        </header>

        <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-700 dark:bg-slate-900">
            <p class="text-lg font-medium">No sectors yet</p>
            <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                Add your first sector whenever you are ready.
            </p>
        </div>
    </div>
</x-app-layout>
