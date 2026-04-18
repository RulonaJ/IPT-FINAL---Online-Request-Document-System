<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use App\Models\DocumentType;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = DocumentRequest::with(['user', 'documentType']);

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->dateBetween($request->from_date, $request->to_date);
        }

        if ($request->filled('document_type_id')) {
            $query->where('document_type_id', $request->document_type_id);
        }

        $summaryQuery = clone $query;
        $requests = $query->latest()->paginate(20)->withQueryString();

        $stats = $summaryQuery
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $documentTypes = DocumentType::orderBy('name')->get();

        return view('reports.index', compact('requests', 'stats', 'documentTypes'));
    }

    public function exportPdf(Request $request)
    {
        $query = DocumentRequest::with(['user', 'documentType']);

        if ($request->filled('status')) {
            $query->status($request->status);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->dateBetween($request->from_date, $request->to_date);
        }

        if ($request->filled('document_type_id')) {
            $query->where('document_type_id', $request->document_type_id);
        }

        $requests = $query->latest()->get();

        $pdf = Pdf::loadView('pdf.report', compact('requests'));
        return $pdf->download('report-' . now()->format('Y-m-d') . '.pdf');
    }
}
