@if (session('status'))
    <div id="flash-message" class="mt-8 flex items-center gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 dark:border-emerald-800 dark:bg-emerald-950 dark:text-emerald-300" role="status">
        <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="9" />
            <path d="m8.5 12.5 2.5 2.5 4.5-5" />
        </svg>

        <p class="flex-1">{{ session('status') }}</p>

        <button
            type="button"
            data-flash-close
            aria-label="Dismiss message"
            class="inline-flex size-7 cursor-pointer items-center justify-center rounded-lg transition hover:bg-emerald-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-emerald-500 dark:hover:bg-emerald-900"
        >
            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M18 6 6 18M6 6l12 12" />
            </svg>
        </button>
    </div>

    <script>
        (() => {
            const message = document.getElementById('flash-message');

            const dismiss = () => message.remove();

            message.querySelector('[data-flash-close]').addEventListener('click', dismiss);
            setTimeout(dismiss, 5000);
        })();
    </script>
@endif
