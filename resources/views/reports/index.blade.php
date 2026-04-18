<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Reporting</span>
                <h1 class="page-title mt-3">Request reports</h1>
                <p class="page-copy mt-3">Analyze request volume, review filtered activity, and export a PDF copy of the current report view.</p>
            </div>

            <a href="{{ route('reports.export', request()->query()) }}" class="btn-primary">Export PDF</a>
        </div>
    </x-slot>

    <div class="app-container space-y-6">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach (['pending', 'processing', 'completed', 'rejected'] as $status)
                <div class="metric-card">
                    <p class="metric-label">{{ \Illuminate\Support\Str::headline($status) }}</p>
                    <p class="metric-value">{{ $stats[$status] ?? 0 }}</p>
                </div>
            @endforeach
        </div>

        <section class="app-panel p-6 sm:p-8">
            <form method="GET" class="grid gap-4 xl:grid-cols-[210px_1fr_180px_180px_auto_auto]">
                <select name="status" class="form-select">
                    <option value="">All Statuses</option>
                    @foreach (['pending', 'processing', 'completed', 'rejected'] as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ \Illuminate\Support\Str::headline($status) }}</option>
                    @endforeach
                </select>

                <select name="document_type_id" class="form-select">
                    <option value="">All Document Types</option>
                    @foreach ($documentTypes as $type)
                        <option value="{{ $type->id }}" @selected((string) request('document_type_id') === (string) $type->id)>{{ $type->name }}</option>
                    @endforeach
                </select>

                <input type="date" name="from_date" value="{{ request('from_date') }}" class="form-input">
                <input type="date" name="to_date" value="{{ request('to_date') }}" class="form-input">
                <button type="submit" class="btn-primary">Apply</button>
                <a href="{{ route('reports.index') }}" class="btn-secondary">Clear</a>
            </form>

            <div class="mt-6">
                @if ($requests->isEmpty())
                    <div class="empty-state">
                        No report rows match the selected filters.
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
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $request)
                                    <tr>
                                        <td class="font-semibold text-[color:var(--app-ink-strong)]">{{ $request->reference_number }}</td>
                                        <td>{{ $request->user->name }}</td>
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

                    <div class="mt-6">
                        {{ $requests->links() }}
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-app-layout>
