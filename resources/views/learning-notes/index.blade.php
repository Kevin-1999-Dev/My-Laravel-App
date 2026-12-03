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

        <form method="GET" action="{{ route('learning-notes.index') }}" class="mt-8 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm dark:border-slate-800 dark:bg-slate-900">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                <div>
                    <label for="filter-title" class="block text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">Title</label>
                    <input id="filter-title" name="title" type="text" value="{{ $filters['title'] ?? '' }}" placeholder="Search by title..." class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500">
                </div>

                <div>
                    <label for="filter-start-date" class="block text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">Start date from</label>
                    <input id="filter-start-date" name="start_date" type="date" value="{{ $filters['start_date'] ?? '' }}" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>

                <div>
                    <label for="filter-end-date" class="block text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">End date to</label>
                    <input id="filter-end-date" name="end_date" type="date" value="{{ $filters['end_date'] ?? '' }}" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                </div>

                <div>
                    <label for="filter-version" class="block text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">Version</label>
                    <select id="filter-version" name="version" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                        <option value="" @selected(empty($filters['version']))>All versions</option>
                        <option value="13" @selected(($filters['version'] ?? '') === '13')>13</option>
                        <option value="14" @selected(($filters['version'] ?? '') === '14')>14</option>
                        <option value="15" @selected(($filters['version'] ?? '') === '15')>15</option>
                    </select>
                </div>

                <div>
                    <label for="filter-status" class="block text-xs font-semibold tracking-wide text-slate-500 uppercase dark:text-slate-400">Status</label>
                    <select id="filter-status" name="status" class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100">
                        <option value="" @selected(empty($filters['status']))>All statuses</option>
                        <option value="pending" @selected(($filters['status'] ?? '') === 'pending')>Pending</option>
                        <option value="done" @selected(($filters['status'] ?? '') === 'done')>Done</option>
                    </select>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-950">
                    Apply filters
                </button>

                @if ($hasFilters)
                    <a href="{{ route('learning-notes.index') }}" class="rounded-xl px-4 py-2.5 text-sm font-semibold text-slate-500 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                        Clear filters
                    </a>
                @endif
            </div>
        </form>

        <x-flash-message />

        @if ($learningNotes->isEmpty())
            <div class="mt-10 rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center dark:border-slate-700 dark:bg-slate-900">
                @if ($hasFilters)
                    <p class="text-lg font-medium">No matching notes</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Try changing or clearing your filters.
                    </p>
                @else
                    <p class="text-lg font-medium">No notes yet</p>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        Click "Create note" to add your first one.
                    </p>
                @endif
            </div>
        @else
            <div class="mt-10 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm dark:border-slate-800 dark:bg-slate-900">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-slate-200 bg-slate-50 text-xs font-semibold tracking-wider text-slate-500 uppercase dark:border-slate-800 dark:bg-slate-950 dark:text-slate-400">
                        <tr>
                            <th scope="col" class="px-6 py-4">Title</th>
                            <th scope="col" class="px-6 py-4">Start date</th>
                            <th scope="col" class="px-6 py-4">End date</th>
                            <th scope="col" class="px-6 py-4">Status</th>
                            <th scope="col" class="px-6 py-4">Version</th>
                            <th scope="col" class="px-6 py-4"><span class="sr-only">Actions</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        @foreach ($learningNotes as $note)
                            <tr class="transition hover:bg-slate-50 dark:hover:bg-slate-800/50">
                                <td class="px-6 py-4 font-medium">
                                    <a href="{{ route('learning-notes.edit', $note) }}" class="text-slate-900 transition hover:text-indigo-600 hover:underline dark:text-slate-100 dark:hover:text-indigo-400">
                                        {{ $note->title }}
                                    </a>
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-300">
                                    {{ $note->start_date->format('M d, Y') }}
                                </td>
                                <td class="whitespace-nowrap px-6 py-4 text-slate-600 dark:text-slate-300">
                                    {{ $note->end_date?->format('M d, Y') ?? '—' }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($note->status === 'done')
                                        <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-xs font-semibold text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                                            Done
                                        </span>
                                    @else
                                        <span class="rounded-full bg-amber-100 px-2.5 py-1 text-xs font-semibold text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-700 dark:bg-indigo-500/15 dark:text-indigo-300">
                                        v{{ $note->version }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a
                                            href="{{ route('learning-notes.edit', $note) }}"
                                            aria-label="Edit {{ $note->title }}"
                                            title="Edit note"
                                            class="inline-flex size-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-indigo-50 hover:text-indigo-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 dark:text-slate-400 dark:hover:bg-indigo-500/10 dark:hover:text-indigo-400"
                                        >
                                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z" />
                                            </svg>
                                        </a>

                                        <form method="POST" action="{{ route('learning-notes.destroy', $note) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                aria-label="Delete {{ $note->title }}"
                                                title="Delete note"
                                                class="inline-flex size-9 cursor-pointer items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-600 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-red-500 dark:text-slate-400 dark:hover:bg-red-500/10 dark:hover:text-red-400"
                                            >
                                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $learningNotes->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
