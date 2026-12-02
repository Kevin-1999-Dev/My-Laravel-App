<x-app-layout title="Learning Notes">
    <div class="mx-auto max-w-4xl px-6 py-12">
        <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M11 18l-6-6 6-6" />
            </svg>
            Back to home
        </a>

        <header class="mt-8 flex flex-wrap items-center justify-between gap-6">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Learning Notes</h1>
                <p class="mt-2 text-slate-600 dark:text-slate-400">
                    Capture, review, and organize everything you learn.
                </p>
            </div>

            <a href="{{ route('learning-notes.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-950">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Create note
            </a>
        </header>

        @if (session('status'))
            <div class="mt-8 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        @if ($learningNotes->isEmpty())
            <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-700 dark:bg-slate-900">
                <p class="text-lg font-medium">No notes yet</p>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    Click "Create note" to add your first one.
                </p>
            </div>
        @else
            <ul class="mt-10 grid gap-4 sm:grid-cols-2">
                @foreach ($learningNotes as $note)
                    <li class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900">
                        <div class="flex items-start justify-between gap-3">
                            <h2 class="text-lg font-semibold">{{ $note->title }}</h2>
                            <span class="shrink-0 rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                v{{ $note->version }}
                            </span>
                        </div>

                        <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                            {{ $note->start_date->format('M d, Y') }} &ndash; {{ $note->end_date->format('M d, Y') }}
                        </p>

                        <p class="mt-3 line-clamp-3 text-sm text-slate-600 dark:text-slate-300">
                            {{ $note->description }}
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
</x-app-layout>
