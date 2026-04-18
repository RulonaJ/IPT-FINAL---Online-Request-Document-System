<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Catalog Management</span>
                <h1 class="page-title mt-3">Add a document type</h1>
                <p class="page-copy mt-3">Create a new requestable document entry with its description, service fee, and supporting image rule.</p>
            </div>

            <a href="{{ route('document-types.index') }}" class="btn-secondary">Back to Document Types</a>
        </div>
    </x-slot>

    <div class="app-container">
        <section class="app-panel p-6 sm:p-8">
            @include('document-types._form', [
                'action' => route('document-types.store'),
                'method' => 'POST',
                'documentType' => new \App\Models\DocumentType(),
                'submitLabel' => 'Create Document Type',
            ])
        </section>
    </div>
</x-app-layout>
