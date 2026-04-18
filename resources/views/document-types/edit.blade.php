<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Catalog Management</span>
                <h1 class="page-title mt-3">Edit document type</h1>
                <p class="page-copy mt-3">Update the request label, descriptive guidance, fee, and file requirement for this document type.</p>
            </div>

            <a href="{{ route('document-types.index') }}" class="btn-secondary">Back to Document Types</a>
        </div>
    </x-slot>

    <div class="app-container">
        <section class="app-panel p-6 sm:p-8">
            @include('document-types._form', [
                'action' => route('document-types.update', $documentType),
                'method' => 'PUT',
                'documentType' => $documentType,
                'submitLabel' => 'Save Changes',
            ])
        </section>
    </div>
</x-app-layout>
