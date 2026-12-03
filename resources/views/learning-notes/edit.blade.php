<x-app-layout title="Edit Learning Note">
    <div class="mx-auto max-w-3xl px-6 py-12">
        <a href="{{ route('learning-notes.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 transition hover:text-indigo-600 dark:text-slate-400 dark:hover:text-indigo-400">
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M11 18l-6-6 6-6" />
            </svg>
            Back to notes
        </a>

        <header class="mt-8">
            <h1 class="text-3xl font-bold tracking-tight">Edit Learning Note</h1>
            <p class="mt-2 text-slate-600 dark:text-slate-400">
                Update the details below and save your changes.
            </p>
        </header>

        <form method="POST" action="{{ route('learning-notes.update', $learningNote) }}" class="mt-8 space-y-6 rounded-3xl border border-slate-200 bg-white p-6 shadow-sm dark:border-slate-800 dark:bg-slate-900 sm:p-8">
            @csrf
            @method('PUT')

            <div class="grid gap-6 sm:grid-cols-2">
                <div>
                    <label for="start_date" class="block text-sm font-semibold">Start date</label>
                    <input
                        id="start_date"
                        name="start_date"
                        type="date"
                        value="{{ old('start_date', $learningNote->start_date?->format('Y-m-d')) }}"
                        required
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                    >
                    @error('start_date')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="end_date" class="block text-sm font-semibold">
                        End date <span class="font-normal text-slate-400 dark:text-slate-500">(optional)</span>
                    </label>
                    <input
                        id="end_date"
                        name="end_date"
                        type="date"
                        value="{{ old('end_date', $learningNote->end_date?->format('Y-m-d')) }}"
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                    >
                    @error('end_date')
                        <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="title" class="block text-sm font-semibold">Title</label>
                <input
                    id="title"
                    name="title"
                    type="text"
                    value="{{ old('title', $learningNote->title) }}"
                    placeholder="What did you learn?"
                    required
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                >
                @error('title')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold">Description</label>
                <textarea
                    id="description"
                    name="description"
                    rows="7"
                    placeholder="Write your notes here..."
                    required
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100 dark:placeholder:text-slate-500"
                >{{ old('description', $learningNote->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="version" class="block text-sm font-semibold">Version</label>
                <select
                    id="version"
                    name="version"
                    required
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                >
                    <option value="" disabled @selected(old('version', $learningNote->version) === null)>Select a version</option>
                    <option value="13" @selected(old('version', $learningNote->version) === '13')>13</option>
                    <option value="14" @selected(old('version', $learningNote->version) === '14')>14</option>
                    <option value="15" @selected(old('version', $learningNote->version) === '15')>15</option>
                </select>
                @error('version')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="status" class="block text-sm font-semibold">Status</label>
                <select
                    id="status"
                    name="status"
                    required
                    class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20 dark:border-slate-700 dark:bg-slate-950 dark:text-slate-100"
                >
                    <option value="pending" @selected(old('status', $learningNote->status) === 'pending')>Pending</option>
                    <option value="done" @selected(old('status', $learningNote->status) === 'done')>Done</option>
                </select>
                @error('status')
                    <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-wrap items-center justify-end gap-4 border-t border-slate-200 pt-6 dark:border-slate-800">
                <a href="{{ route('learning-notes.index') }}" class="rounded-xl px-5 py-3 text-sm font-semibold text-slate-600 transition hover:text-slate-900 dark:text-slate-400 dark:hover:text-white">
                    Cancel
                </a>
                <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500 focus-visible:ring-offset-2 dark:focus-visible:ring-offset-slate-950">
                    Save changes
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
