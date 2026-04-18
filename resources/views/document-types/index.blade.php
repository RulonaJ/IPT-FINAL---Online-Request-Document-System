<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="section-label">Catalog Management</span>
                <h1 class="page-title mt-3">Document types</h1>
                <p class="page-copy mt-3">Configure the set of documents students can request, including fees, descriptions, and supporting image requirements.</p>
            </div>

            <a href="{{ route('document-types.create') }}" class="btn-primary">Add Document Type</a>
        </div>
    </x-slot>

    <div class="app-container space-y-6">
        <x-flash-stack />

        <section class="app-panel p-6 sm:p-8">
            @if ($documentTypes->isEmpty())
                <div class="empty-state">
                    No document types have been created yet.
                </div>
            @else
                <div class="data-table-wrap">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Fee</th>
                                <th>Requires Image</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($documentTypes as $type)
                                <tr>
                                    <td class="font-semibold text-[color:var(--app-ink-strong)]">{{ $type->name }}</td>
                                    <td>{{ $type->description ?: 'No description provided.' }}</td>
                                    <td>&#8369;{{ number_format($type->fee, 2) }}</td>
                                    <td>{{ $type->requires_image ? 'Yes' : 'No' }}</td>
                                    <td class="space-x-4 whitespace-nowrap">
                                        <a href="{{ route('document-types.edit', $type) }}" class="table-action">Edit</a>
                                        <form action="{{ route('document-types.destroy', $type) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="table-action" onclick="return confirm('Delete this document type?')">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-app-layout>
