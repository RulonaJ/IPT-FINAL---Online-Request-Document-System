@php($appName = config('app.name') === 'Laravel' ? 'Document Request System' : config('app.name'))

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-3 text-left']) }}>
    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-[color:var(--app-ink)] text-white shadow-lg shadow-slate-900/10">
        <svg viewBox="0 0 24 24" aria-hidden="true" class="h-6 w-6 fill-none stroke-current" stroke-width="1.8">
            <path d="M7 3.75h7.5L19 8.25v12a.75.75 0 0 1-.75.75H7.75A.75.75 0 0 1 7 20.25z" />
            <path d="M14.5 3.75v4.5H19" />
            <path d="M9.5 12h5" />
            <path d="M9.5 15.5h5" />
        </svg>
    </span>
    <span class="min-w-0">
        <span class="block truncate text-sm font-semibold uppercase tracking-[0.26em]" style="color: var(--logo-kicker-color, var(--app-accent));">Records Office</span>
        <span class="block truncate text-lg font-semibold" style="color: var(--logo-title-color, var(--app-ink-strong));">{{ $appName }}</span>
    </span>
</span>
