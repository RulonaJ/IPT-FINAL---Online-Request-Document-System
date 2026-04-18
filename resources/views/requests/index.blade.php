<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Student Requests</span>
                <h1 class="page-title mt-3">My document requests</h1>
                <p class="page-copy mt-3">Review submitted requests, monitor processing status, and access request details or downloadable proof.</p>
            </div>

            <a href="{{ route('requests.create') }}" class="btn-primary">Create New Request</a>
        </div>
    </x-slot>

    <div class="app-container space-y-6">
        <x-flash-stack />

        <section class="app-panel p-6 sm:p-8">
            @if ($requests->isEmpty())
                <div class="empty-state">
                    No requests submitted yet. Start by creating a new document request.
                </div>
            @else
                <div class="data-table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Reference</th>
                                <th>Document Type</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($requests as $request)
                                <tr>
                                    <td class="font-semibold text-[color:var(--app-ink-strong)]">{{ $request->reference_number }}</td>
                                    <td>{{ $request->documentType->name }}</td>
                                    <td>
                                        <span class="status-badge" data-tone="{{ $request->status_tone }}">{{ $request->status_label }}</span>
                                    </td>
                                    <td>{{ $request->created_at->format('M d, Y') }}</td>
                                    <td class="space-x-4 whitespace-nowrap">
                                        <a href="{{ route('requests.show', $request) }}" class="table-action">View</a>
                                        <a href="{{ route('requests.download', $request) }}" class="table-action">Download PDF</a>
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
        </section>
    </div>
</x-app-layout>
