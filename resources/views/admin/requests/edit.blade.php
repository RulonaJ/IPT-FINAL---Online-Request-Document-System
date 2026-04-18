<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Request Processing</span>
                <h1 class="page-title mt-3">{{ $documentRequest->reference_number }}</h1>
                <p class="page-copy mt-3">Review the request details below and update its current office processing status.</p>
            </div>

            <a href="{{ route('admin.requests.index') }}" class="btn-secondary">Back to Queue</a>
        </div>
    </x-slot>

    <div class="app-container">
        <div class="grid gap-8 xl:grid-cols-[1fr_0.8fr]">
            <section class="app-panel p-6 sm:p-8">
                <div class="grid gap-5 md:grid-cols-2">
                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Requester</p>
                        <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->user->name }}</p>
                        <p class="mt-1 text-sm text-slate-600">{{ $documentRequest->user->email }}</p>
                    </div>

                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Current Status</p>
                        <div class="mt-3">
                            <span class="status-badge" data-tone="{{ $documentRequest->status_tone }}">{{ $documentRequest->status_label }}</span>
                        </div>
                    </div>

                    <div class="app-panel-muted p-4">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Document</p>
                        <p class="mt-3 text-lg font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->documentType->name }}</p>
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

                @if ($documentRequest->image_path)
                    <div class="mt-6 app-panel-muted p-5">
                        <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Supporting Image</p>
                        <img src="{{ asset('storage/' . $documentRequest->image_path) }}" alt="Supporting image" class="mt-4 max-h-80 rounded-[24px] border border-[color:var(--app-line)] object-cover">
                    </div>
                @endif
            </section>

            <section class="app-panel p-6 sm:p-8">
                <div class="mb-6 rounded-[24px] border border-dashed border-[color:var(--app-line)] bg-[rgba(23,48,66,0.03)] px-4 py-5 text-center">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Reference Number</p>
                    <p class="mt-2 text-2xl font-semibold text-[color:var(--app-ink-strong)]">{{ $documentRequest->reference_number }}</p>
                </div>

                <form method="POST" action="{{ route('admin.requests.update', $documentRequest) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="status" class="form-label">Update Status</label>
                        <select name="status" id="status" class="form-select" required>
                            @foreach (\App\Models\DocumentRequest::STATUSES as $status)
                                <option value="{{ $status }}" @selected(old('status', $documentRequest->status) === $status)>{{ \Illuminate\Support\Str::headline($status) }}</option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('status')" class="mt-2" />
                    </div>

                    <div>
                        <label for="admin_remarks" class="form-label">Office Remarks</label>
                        <textarea name="admin_remarks" id="admin_remarks" rows="5" class="form-textarea" placeholder="Add notes for the requester or internal process context.">{{ old('admin_remarks', $documentRequest->admin_remarks) }}</textarea>
                        <x-input-error :messages="$errors->get('admin_remarks')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="btn-primary">Save Update</button>
                        <a href="{{ route('admin.requests.index') }}" class="btn-secondary">Cancel</a>
                    </div>
                </form>

                <div class="mt-6 rounded-[24px] border border-[color:var(--app-line)] bg-white p-5">
                    <p class="text-center text-xs font-semibold uppercase tracking-[0.22em] text-slate-500">Tracking QR Code</p>
                    <div class="mt-4 flex justify-center">
                        {!! $documentRequest->qr_code !!}
                    </div>
                    <p class="mt-4 text-center text-sm leading-7 text-slate-600">Scan to open the public tracking page tied to this reference number.</p>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
