<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Processing Queue</span>
                <h1 class="page-title mt-3">Manage document requests</h1>
                <p class="page-copy mt-3">Filter requests, review requester details, and move each request through the office workflow.</p>
            </div>
        </div>
    </x-slot>

    <div class="app-container space-y-6">
        <x-flash-stack />

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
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
            <div class="metric-card">
                <p class="metric-label">Rejected</p>
                <p class="metric-value">{{ $stats['rejected'] }}</p>
            </div>
        </div>

        <section class="app-panel p-6 sm:p-8">
            <form method="GET" class="grid gap-4 xl:grid-cols-[1fr_220px_auto_auto]">
                <input type="text" name="search" placeholder="Search by reference, requester, email, or document" value="{{ request('search') }}" class="form-input">

                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach (\App\Models\DocumentRequest::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ \Illuminate\Support\Str::headline($status) }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn-primary">Apply Filters</button>
                <a href="{{ route('admin.requests.index') }}" class="btn-secondary">Clear</a>
            </form>

            <div class="mt-6">
                @if ($requests->isEmpty())
                    <div class="empty-state">
                        No requests match the current filters.
                    </div>
                @else
                    <div class="data-table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Reference</th>
                                    <th>Requester</th>
                                    <th>Document</th>
                                    <th>Status</th>
                                    <th>Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $request)
                                    <tr>
                                        <td class="font-semibold text-[color:var(--app-ink-strong)]">{{ $request->reference_number }}</td>
                                        <td>
                                            <div class="font-medium text-[color:var(--app-ink-strong)]">{{ $request->user->name }}</div>
                                            <div class="text-xs uppercase tracking-[0.18em] text-slate-500">{{ $request->user->email }}</div>
                                        </td>
                                        <td>{{ $request->documentType->name }}</td>
                                        <td>
                                            <span class="status-badge" data-tone="{{ $request->status_tone }}">{{ $request->status_label }}</span>
                                        </td>
                                        <td>{{ $request->created_at->format('M d, Y') }}</td>
                                        <td class="space-x-4 whitespace-nowrap">
                                            <a href="{{ route('admin.requests.edit', $request) }}" class="table-action">Process</a>
                                            <a href="{{ route('requests.show', $request) }}" class="table-action">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
