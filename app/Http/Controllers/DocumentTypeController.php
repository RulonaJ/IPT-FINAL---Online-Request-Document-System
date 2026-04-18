<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use Illuminate\Http\Request;

class DocumentTypeController extends Controller
{
    public function index()
    {
        $documentTypes = DocumentType::all();
        return view('document-types.index', compact('documentTypes'));
    }

    public function create()
    {
        return view('document-types.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fee' => 'required|numeric|min:0',
        ]);

        $validated['requires_image'] = $request->boolean('requires_image');

        DocumentType::create($validated);

        return redirect()->route('document-types.index')->with('success', 'Document type created.');
    }

    public function edit(DocumentType $documentType)
    {
        return view('document-types.edit', compact('documentType'));
    }

    public function update(Request $request, DocumentType $documentType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'fee' => 'required|numeric|min:0',
        ]);

        $validated['requires_image'] = $request->boolean('requires_image');

        $documentType->update($validated);

        return redirect()->route('document-types.index')->with('success', 'Document type updated.');
    }

    public function destroy(DocumentType $documentType)
    {
        if ($documentType->requests()->exists()) {
            return redirect()
                ->route('document-types.index')
                ->with('error', 'This document type is already used in requests and cannot be deleted.');
        }

        $documentType->delete();

        return redirect()->route('document-types.index')->with('success', 'Document type deleted.');
    }
}
