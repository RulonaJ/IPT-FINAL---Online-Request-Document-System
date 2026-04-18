<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Request Details</span>
                <h1 class="page-title mt-3">{{ $documentRequest->reference_number }}</h1>
                <p class="page-copy mt-3">Review the current request status, office remarks, attached files, and verification details.</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('requests.download', $documentRequest) }}" class="btn-primary">Download PDF</a>
                <a href="{{ route('requests.index') }}" class="btn-secondary">Back to My Requests</a>
            </div>
        </div>
    </x-slot>

    <div class="app-container">
        <div class="grid gap-8 xl:grid-cols-[1fr_0.75fr]">
            <section class="app-panel p-6 sm:p-8">
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Status</p>
                        <div class="mt-3">
                            <span class="status-badge" data-tone="{{ $documentRequest->status_tone }}">{{ $documentRequest->status_label }}</span>
                        </div>
                    </div>

                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Document Type</p>
                        <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->documentType->name }}</p>
                    </div>

                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Fee</p>
                        <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">&#8369;{{ number_format($documentRequest->documentType->fee, 2) }}</p>
                    </div>

                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Submitted On</p>
                        <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->created_at->format('F d, Y h:i A') }}</p>
                    </div>
                </div>

                <div class="mt-6 app-panel-muted p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Purpose</p>
                    <p class="mt-3 text-sm leading-7 text-slate-700">{{ $documentRequest->purpose }}</p>
                </div>

                @if ($documentRequest->admin_remarks)
                    <div class="mt-6 app-panel-muted p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Office Remarks</p>
                        <p class="mt-3 text-sm leading-7 text-slate-700">{{ $documentRequest->admin_remarks }}</p>
                    </div>
                @endif

                @if ($documentRequest->image_path)
                    <div class="mt-6 app-panel-muted p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Uploaded Supporting Image</p>
                        <img src="{{ asset('storage/' . $documentRequest->image_path) }}" alt="Supporting document" class="mt-4 max-h-80 rounded-[24px] border border-[color:var(--app-line)] object-cover">
                    </div>
                @endif
            </section>

            <aside class="space-y-6">
                <section class="app-panel p-6 sm:p-8">
                    <span class="section-label">Tracking</span>
                    <h2 class="mt-3 text-2xl font-semibold text-[color:var(--app-ink-strong)]">Public verification link</h2>
                    <p class="mt-3 text-sm leading-7 text-slate-600">Use the reference number or scan the QR code to open the public tracking page for this request.</p>
                    <div class="mt-5 rounded-[24px] border border-dashed border-[color:var(--app-line)] bg-[rgba(23,48,66,0.03)] px-4 py-5 text-center">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Reference Number</p>
                        <p class="mt-2 text-2xl font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->reference_number }}</p>
                    </div>
                    <div class="mt-5 rounded-[24px] border border-[color:var(--app-line)] bg-white p-5">
                        <p class="text-center text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Tracking QR Code</p>
                        <div class="mt-4 flex justify-center">
                            {!! $documentRequest->qr_code !!}
                        </div>
                    </div>
                </section>
            </aside>
        </div>
    </div>
</x-app-layout>
