<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Validation\Rule;

class DocumentRequestController extends Controller
{
    public function index()
    {
        $requests = Auth::user()->documentRequests()->with('documentType')->latest()->paginate(10);
        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        $documentTypes = DocumentType::query()->orderBy('name')->get();
        return view('requests.create', compact('documentTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'document_type_id' => 'required|exists:document_types,id',
            'purpose' => 'required|string|max:500',
        ]);

        $documentType = DocumentType::findOrFail($validated['document_type_id']);

        $validated = array_merge($validated, $request->validate([
            'image' => [
                Rule::requiredIf((bool) $documentType->requires_image),
                'nullable',
                'image',
                'max:2048',
            ],
        ]));

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('request-images', 'public');
        }

        DocumentRequest::create([
            'user_id' => Auth::id(),
            'document_type_id' => $validated['document_type_id'],
            'purpose' => $validated['purpose'],
            'image_path' => $imagePath,
            'status' => 'pending',
        ]);

        return redirect()->route('requests.index')->with('success', 'Request submitted successfully.');
    }

    public function show(DocumentRequest $documentRequest)
    {
        $this->authorize('view', $documentRequest);
        $documentRequest->loadMissing(['documentType', 'user']);

        return view('requests.show', compact('documentRequest'));
    }

    public function downloadPdf(DocumentRequest $documentRequest)
    {
        $this->authorize('view', $documentRequest);
        $documentRequest->loadMissing(['documentType', 'user']);

        $pdf = Pdf::loadView('pdf.request-details', compact('documentRequest'));

        return $pdf->download('request-' . $documentRequest->reference_number . '.pdf');
    }

    // Admin/Staff Methods
    public function adminIndex(Request $request)
    {
        $query = DocumentRequest::with(['user', 'documentType']);

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($builder) use ($search) {
                $builder->where('reference_number', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('documentType', function ($typeQuery) use ($search) {
                        $typeQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $requests = $query->latest()->paginate(15)->withQueryString();
        $summaryQuery = clone $query;

        return view('admin.requests.index', [
            'requests' => $requests,
            'stats' => [
                'pending' => (clone $summaryQuery)->status('pending')->count(),
                'processing' => (clone $summaryQuery)->status('processing')->count(),
                'completed' => (clone $summaryQuery)->status('completed')->count(),
                'rejected' => (clone $summaryQuery)->status('rejected')->count(),
            ],
        ]);
    }

    public function edit(DocumentRequest $documentRequest)
    {
        $this->authorize('update', $documentRequest);
        $documentRequest->loadMissing(['user', 'documentType']);

        return view('admin.requests.edit', compact('documentRequest'));
    }

    public function update(Request $request, DocumentRequest $documentRequest)
    {
        $this->authorize('update', $documentRequest);

        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,rejected',
            'admin_remarks' => 'nullable|string',
        ]);

        $oldStatus = $documentRequest->status;
        $documentRequest->update($validated);

        if ($validated['status'] === 'completed' && $oldStatus !== 'completed') {
            $documentRequest->processed_at = now();
        } elseif ($validated['status'] !== 'completed') {
            $documentRequest->processed_at = null;
        }

        $documentRequest->save();

        return redirect()->route('admin.requests.index')->with('success', 'Request updated.');
    }
}
