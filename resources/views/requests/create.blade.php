<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">New Request</span>
                <h1 class="page-title mt-3">Submit a document request</h1>
                <p class="page-copy mt-3">Choose the needed document type, state your purpose clearly, and include a supporting image when required.</p>
            </div>

            <a href="{{ route('requests.index') }}" class="btn-secondary">Back to My Requests</a>
        </div>
    </x-slot>

    <div class="app-container">
        <div class="grid gap-8 xl:grid-cols-[1fr_0.7fr]">
            <section class="app-panel p-6 sm:p-8">
                <form method="POST" action="{{ route('requests.store') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div>
                        <label for="document_type_id" class="form-label">Document Type</label>
                        <select name="document_type_id" id="document_type_id" class="form-select" required>
                            <option value="">Select a document type</option>
                            @foreach ($documentTypes as $type)
                                <option
                                    value="{{ $type->id }}"
                                    data-description="{{ $type->description }}"
                                    data-fee="{{ number_format($type->fee, 2) }}"
                                    data-requires-image="{{ $type->requires_image ? '1' : '0' }}"
                                    @selected(old('document_type_id') == $type->id)
                                >
                                    {{ $type->name }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('document_type_id')" class="mt-2" />
                    </div>

                    <div>
                        <label for="purpose" class="form-label">Purpose of Request</label>
                        <textarea name="purpose" id="purpose" rows="4" class="form-textarea" placeholder="State why you are requesting this document." required>{{ old('purpose') }}</textarea>
                        <x-input-error :messages="$errors->get('purpose')" class="mt-2" />
                    </div>

                    <div id="image-upload-section" class="{{ old('image') ? '' : 'hidden' }}">
                        <label for="image" class="form-label">Supporting Image</label>
                        <input type="file" name="image" id="image" accept="image/*" class="form-input py-2.5">
                        <p class="mt-2 text-sm text-slate-500">Upload a clear supporting image when the selected document type requires it.</p>
                        <x-input-error :messages="$errors->get('image')" class="mt-2" />
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="btn-primary">Submit Request</button>
                        <a href="{{ route('requests.index') }}" class="btn-secondary">Cancel</a>
                    </div>
                </form>
            </section>

            <aside class="space-y-6">
                <section class="app-panel p-6 sm:p-8">
                    <span class="section-label">Selection Summary</span>
                    <div class="mt-4 space-y-4">
                        <div class="app-panel-muted p-4">
                            <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Estimated Fee</p>
                            <p id="selected-fee" class="mt-2 text-2xl font-semibold text-[color:var(--app-ink-strong)]">&#8369;0.00</p>
                        </div>
                        <div class="app-panel-muted p-4">
                            <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Document Notes</p>
                            <p id="selected-description" class="mt-2 text-sm leading-7 text-slate-600">Select a document type to view its notes and requirements.</p>
                        </div>
                        <div class="app-panel-muted p-4">
                            <p class="text-sm font-semibold text-[color:var(--app-ink-strong)]">Supporting Image Requirement</p>
                            <p id="selected-requirement" class="mt-2 text-sm leading-7 text-slate-600">The form will notify you if an image is required for the selected request.</p>
                        </div>
                    </div>
                </section>

                <section class="app-panel p-6 sm:p-8">
                    <span class="section-label">Before You Submit</span>
                    <div class="mt-4 space-y-4 text-sm leading-7 text-slate-600">
                        <p>Use a precise purpose so staff can process the request without follow-up delays.</p>
                        <p>Check document requirements carefully, especially when a supporting image is needed.</p>
                        <p>Keep the generated reference number after submission for status tracking and verification.</p>
                    </div>
                </section>
            </aside>
        </div>
    </div>

    <script>
        const selectElement = document.getElementById('document_type_id');
        const imageSection = document.getElementById('image-upload-section');
        const feeElement = document.getElementById('selected-fee');
        const descriptionElement = document.getElementById('selected-description');
        const requirementElement = document.getElementById('selected-requirement');
        const imageInput = document.getElementById('image');

        function updateDocumentSummary() {
            const selected = selectElement.options[selectElement.selectedIndex];
            const requiresImage = selected?.dataset?.requiresImage === '1';
            const fee = selected?.dataset?.fee ?? '0.00';
            const description = selected?.dataset?.description?.trim() || 'No additional notes are available for this document type.';

            feeElement.textContent = `\u20B1${fee}`;
            descriptionElement.textContent = description;
            requirementElement.textContent = requiresImage
                ? 'A supporting image is required for this request type.'
                : 'No supporting image is required for this request type.';

            imageSection.classList.toggle('hidden', !requiresImage);

            if (!requiresImage) {
                imageInput.value = '';
            }
        }

        selectElement.addEventListener('change', updateDocumentSummary);
        updateDocumentSummary();
    </script>
</x-app-layout>
