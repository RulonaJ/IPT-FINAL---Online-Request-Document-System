<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php($appName = config('app.name') === 'Laravel' ? 'Document Request System' : config('app.name'))
        <title>{{ $appName }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @include('partials.vite-assets')
    </head>
    <body class="antialiased">
        <div class="theme-shell shell-backdrop">
            <div class="app-container flex min-h-screen items-center py-10">
                <div class="grid w-full gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                    <section class="hero-card">
                        <a href="{{ url('/') }}" class="inline-flex" style="--logo-title-color: #ffffff; --logo-kicker-color: rgba(234,216,179,0.86);">
                            <x-application-logo />
                        </a>

                        <div class="mt-10 space-y-6">
                            <span class="section-label text-[rgba(234,216,179,0.86)]">Student and Records Services</span>
                            <h1 class="text-4xl font-semibold leading-tight sm:text-5xl">Request, monitor, and release academic documents with less friction.</h1>
                            <p class="max-w-xl text-base leading-8 text-slate-200">
                                A single workspace for students, staff, and administrators to handle document requests, approvals, progress tracking, and release verification.
                            </p>
                        </div>

                        <div class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Faster Intake</p>
                                <p class="mt-2 text-sm leading-7 text-slate-200">Structured request forms with document-specific requirements.</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Clear Status</p>
                                <p class="mt-2 text-sm leading-7 text-slate-200">Real-time progress visibility for requesters and processors.</p>
                            </div>
                            <div class="rounded-3xl border border-white/10 bg-white/5 p-4">
                                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Verified Release</p>
                                <p class="mt-2 text-sm leading-7 text-slate-200">PDF and QR-ready proof for completed transactions.</p>
                            </div>
                        </div>
                    </section>

                    <section class="app-panel px-6 py-8 sm:px-8">
                        {{ $slot }}
                    </section>
                </div>
            </div>
        </div>
    </body>
</html>
