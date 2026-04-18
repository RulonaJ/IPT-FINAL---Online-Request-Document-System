<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function show($reference)
    {
        $documentRequest = DocumentRequest::where('reference_number', $reference)
            ->with('documentType')
            ->firstOrFail();

        return view('tracking.show', compact('documentRequest'));
    }
}
