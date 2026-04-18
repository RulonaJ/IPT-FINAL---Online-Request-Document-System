<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">{{ $isManagementView ? 'Operations Overview' : 'Student Workspace' }}</span>
                <h1 class="page-title mt-3">Welcome back, {{ $user->name }}.</h1>
                <p class="page-copy mt-3">
                    @if ($isManagementView)
                        Monitor incoming requests, process records efficiently, and keep office output visible.
                    @else
                        Submit new document requests, follow processing updates, and keep your records organized in one place.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap gap-3">
                @if ($isManagementView)
                    <a href="{{ route('admin.requests.index') }}" class="btn-primary">Manage Requests</a>
                    @if ($user->hasRole('admin'))
                        <a href="{{ route('reports.index') }}" class="btn-secondary">Open Reports</a>
                    @endif
                @else
                    <a href="{{ route('requests.create') }}" class="btn-primary">Create Request</a>
                    <a href="{{ route('requests.index') }}" class="btn-secondary">View My Requests</a>
                @endif
            </div>
        </div>
    </x-slot>

    <div class="app-container space-y-8">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="metric-card">
                <p class="metric-label">Total Requests</p>
                <p class="metric-value">{{ $stats['total'] }}</p>
            </div>
            <div class="metric-card">
                <p class="metric-label">Pending</p>
                <p class="metric-value">{{ $stats['pending'] }}</p>
            </div>
            <div class="metric-card">
                <p class="metric-label">Processing</p>
                <p class="metric-value">{{ $stats['processing'] }}</p>
            </div>
            <div class="metric-card">
                <p class="metric-label">Completed</p>
                <p class="metric-value">{{ $stats['completed'] }}</p>
            </div>
        </div>

        <div class="grid gap-8 xl:grid-cols-[1.25fr_0.75fr]">
            <section class="app-panel p-6 sm:p-8">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="section-label">Recent Activity</span>
                        <h2 class="mt-3 text-2xl font-semibold text-[color:var(--app-ink-strong)]">
                            {{ $isManagementView ? 'Latest requests in the queue' : 'Your latest requests' }}
                        </h2>
                    </div>

                    <a href="{{ $isManagementView ? route('admin.requests.index') : route('requests.index') }}" class="btn-ghost">
                        View All
                    </a>
                </div>

                <div class="mt-6">
                    @if ($recentRequests->isEmpty())
                        <div class="empty-state">
                            {{ $isManagementView ? 'No document requests have been submitted yet.' : 'You have not submitted any requests yet.' }}
                        </div>
                    @else
                        <div class="data-table-wrap">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Reference</th>
                                        @if ($isManagementView)
                                            <th>Requester</th>
                                        @endif
                                        <th>Document</th>
                                        <th>Status</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recentRequests as $request)
                                        <tr>
                                            <td class="font-semibold text-[color:var(--app-ink-strong)]">{{ $request->reference_number }}</td>
                                            @if ($isManagementView)
                                                <td>
                                                    <div class="font-medium">{{ $request->user->name }}</div>
                                                    <div class="text-xs uppercase tracking-[0.18em] text-slate-500">{{ $request->user->email }}</div>
                                                </td>
                                            @endif
                                            <td>{{ $request->documentType->name }}</td>
                                            <td>
                                                <span class="status-badge" data-tone="{{ $request->status_tone }}">{{ $request->status_label }}</span>
                                            </td>
                                            <td>{{ $request->created_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </section>

            <section class="space-y-6">
                <div class="app-panel p-6 sm:p-8">
                    <span class="section-label">Quick Access</span>
                    <h2 class="mt-3 text-2xl font-semibold text-[color:var(--app-ink-strong)]">What would you like to do next?</h2>

                    <div class="mt-6 space-y-4">
                        @if ($isManagementView)
                            <a href="{{ route('admin.requests.index') }}" class="app-panel-muted block p-4 transition hover:-translate-y-0.5 hover:shadow-sm">
                                <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Process request queue</p>
                                <p class="mt-2 text-sm leading-7 text-slate-600">Review pending and in-progress document requests.</p>
                            </a>

                            @if ($user->hasRole('admin'))
                                <a href="{{ route('document-types.index') }}" class="app-panel-muted block p-4 transition hover:-translate-y-0.5 hover:shadow-sm">
                                    <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Maintain document types</p>
                                    <p class="mt-2 text-sm leading-7 text-slate-600">{{ $documentTypeCount }} document types currently available for request intake.</p>
                                </a>

                                <a href="{{ route('reports.index') }}" class="app-panel-muted block p-4 transition hover:-translate-y-0.5 hover:shadow-sm">
                                    <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Review reports</p>
                                    <p class="mt-2 text-sm leading-7 text-slate-600">Track operational volume and export filtered request reports.</p>
                                </a>
                            @endif
                        @else
                            <a href="{{ route('requests.create') }}" class="app-panel-muted block p-4 transition hover:-translate-y-0.5 hover:shadow-sm">
                                <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Submit a new request</p>
                                <p class="mt-2 text-sm leading-7 text-slate-600">Choose from {{ $documentTypeCount }} available document types and file a request online.</p>
                            </a>

                            <a href="{{ route('requests.index') }}" class="app-panel-muted block p-4 transition hover:-translate-y-0.5 hover:shadow-sm">
                                <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Check request history</p>
                                <p class="mt-2 text-sm leading-7 text-slate-600">See status changes, download request proof, and review remarks.</p>
                            </a>

                            <a href="{{ route('profile.edit') }}" class="app-panel-muted block p-4 transition hover:-translate-y-0.5 hover:shadow-sm">
                                <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Update account details</p>
                                <p class="mt-2 text-sm leading-7 text-slate-600">Keep your contact details and password current for records-related notices.</p>
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
