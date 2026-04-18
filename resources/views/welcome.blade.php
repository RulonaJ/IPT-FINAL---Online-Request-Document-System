<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php($appName = config('app.name') === 'Laravel' ? 'Document Request System' : config('app.name'))
        <title>{{ $appName }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700|instrument-sans:400,500,600,700&display=swap" rel="stylesheet" />
        @include('partials.vite-assets')
    </head>
    <body class="antialiased">
        <div class="theme-shell shell-backdrop">
            <header class="app-container py-6">
                <div class="flex flex-col gap-4 rounded-[28px] border border-white/70 bg-white/80 px-5 py-4 shadow-sm backdrop-blur sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <a href="{{ url('/') }}" class="inline-flex">
                        <x-application-logo class="max-w-[18rem]" />
                    </a>

                    <div class="flex flex-wrap items-center gap-3">
                        <a href="#track-request" class="btn-ghost">Track Request</a>

                        @auth
                            <a href="{{ route('dashboard') }}" class="btn-primary">Open Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary">Log In</a>
                            <a href="{{ route('register') }}" class="btn-primary">Create Account</a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="app-container pb-12 pt-4">
                <section class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="hero-card">
                        <span class="section-label text-[rgba(234,216,179,0.86)]">Academic Records Workflow</span>
                        <h1 class="mt-5 text-4xl font-semibold leading-tight sm:text-6xl">A clearer way to request, process, and release official documents.</h1>
                        <p class="mt-6 max-w-2xl text-base leading-8 text-slate-200 sm:text-lg">
                            Students can file requests in minutes, staff can manage the queue with better visibility, and administrators can monitor output through reports and status tracking.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            @auth
                                <a href="{{ route('dashboard') }}" class="btn-primary bg-white text-[color:var(--app-ink)] hover:bg-[rgba(255,255,255,0.92)]">Go to Dashboard</a>
                            @else
                                <a href="{{ route('register') }}" class="btn-primary bg-white text-[color:var(--app-ink)] hover:bg-[rgba(255,255,255,0.92)]">Start a Request</a>
                                <a href="{{ route('login') }}" class="btn-secondary border-white/20 bg-white/5 text-white hover:border-white/40 hover:bg-white/10 hover:text-white">Access Existing Account</a>
                            @endauth
                        </div>

                        <div class="mt-10 grid gap-4 sm:grid-cols-3">
                            <div class="rounded-[24px] border border-white/10 bg-white/5 p-5">
                                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Request Intake</p>
                                <p class="mt-3 text-sm leading-7 text-slate-200">Submit requests with purpose, document type, and any required supporting image.</p>
                            </div>
                            <div class="rounded-[24px] border border-white/10 bg-white/5 p-5">
                                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Status Monitoring</p>
                                <p class="mt-3 text-sm leading-7 text-slate-200">Follow progress from pending to release with public reference tracking.</p>
                            </div>
                            <div class="rounded-[24px] border border-white/10 bg-white/5 p-5">
                                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-[rgba(234,216,179,0.84)]">Office Oversight</p>
                                <p class="mt-3 text-sm leading-7 text-slate-200">Manage document catalogs, process queues, and export operational reports.</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <section id="track-request" class="app-panel p-6 sm:p-8">
                            <span class="section-label">Public Tracking</span>
                            <h2 class="mt-4 text-2xl font-semibold text-[color:var(--app-ink-strong)]">Check request progress by reference number</h2>
                            <p class="mt-3 text-sm leading-7 text-slate-600">Enter the reference issued after submission to verify the latest status.</p>

                            <form action="{{ route('tracking.search') }}" method="GET" class="mt-6 space-y-4">
                                <div>
                                    <label for="reference" class="form-label">Reference Number</label>
                                    <input id="reference" name="reference" type="text" class="form-input" placeholder="Example: DR-ABC1234567" required>
                                </div>

                                <button type="submit" class="btn-primary w-full">Track Request</button>
                            </form>
                        </section>

                        <section class="app-panel p-6 sm:p-8">
                            <span class="section-label">How It Works</span>
                            <div class="mt-5 space-y-5">
                                <div class="app-panel-muted p-4">
                                    <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">1. Submit your request</p>
                                    <p class="mt-2 text-sm leading-7 text-slate-600">Choose a document type, provide the request purpose, and upload required supporting files.</p>
                                </div>
                                <div class="app-panel-muted p-4">
                                    <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">2. Wait for processing updates</p>
                                    <p class="mt-2 text-sm leading-7 text-slate-600">Office staff review, process, and annotate requests as they move through the queue.</p>
                                </div>
                                <div class="app-panel-muted p-4">
                                    <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">3. Download proof or verify release</p>
                                    <p class="mt-2 text-sm leading-7 text-slate-600">Completed requests include downloadable proof and QR-enabled verification support.</p>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>
            </main>
        </div>
    </body>
</html>
