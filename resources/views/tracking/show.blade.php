<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($appName = config('app.name') === 'Laravel' ? 'Document Request System' : config('app.name'))
    <title>Track Request | {{ $appName }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
    @include('partials.vite-assets')
</head>
<body class="antialiased">
    <div class="theme-shell shell-backdrop">
        <div class="app-container flex min-h-screen items-center py-10">
            <div class="mx-auto grid w-full max-w-5xl gap-8 lg:grid-cols-[0.9fr_1.1fr]">
                <section class="hero-card">
                    <a href="{{ url('/') }}" class="inline-flex" style="--logo-title-color: #ffffff; --logo-kicker-color: rgba(234,216,179,0.86);">
                        <x-application-logo />
                    </a>

                    <span class="section-label mt-10 block text-[rgba(234,216,179,0.86)]">Public Tracking</span>
                    <h1 class="mt-4 text-4xl font-semibold leading-tight">Request verification and status monitoring</h1>
                    <p class="mt-5 text-base leading-8 text-slate-200">
                        Use this page to verify the current status of a request using the issued reference number.
                    </p>

                    <div class="mt-8 rounded-[28px] border border-white/10 bg-white/5 p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Reference Number</p>
                        <p class="mt-3 text-3xl font-semibold">{{ $documentRequest->reference_number }}</p>
                    </div>

                    <div class="mt-6 rounded-[28px] border border-white/10 bg-white p-5 text-[color:var(--app-ink)]">
                        <p class="text-center text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Tracking QR Code</p>
                        <div class="mt-4 flex justify-center">
                            {!! $documentRequest->qr_code !!}
                        </div>
                    </div>
                </section>

                <section class="app-panel p-6 sm:p-8">
                    <span class="section-label">Tracking Details</span>
                    <h2 class="mt-3 text-2xl font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->documentType->name }}</h2>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="app-panel-muted p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Status</p>
                            <div class="mt-3">
                                <span class="status-badge" data-tone="{{ $documentRequest->status_tone }}">{{ $documentRequest->status_label }}</span>
                            </div>
                        </div>

                        <div class="app-panel-muted p-4">
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Submitted On</p>
                            <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->created_at->format('M d, Y') }}</p>
                        </div>

                        @if ($documentRequest->processed_at)
                            <div class="app-panel-muted p-4 sm:col-span-2">
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Processed On</p>
                                <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->processed_at->format('M d, Y h:i A') }}</p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ url('/') }}" class="btn-secondary">Back to Home</a>
                        <a href="{{ route('tracking.search', ['reference' => $documentRequest->reference_number]) }}" class="btn-ghost">Refresh Tracking</a>
                    </div>
                </section>
            </div>
        </div>
    </div>
</body>
</html>
