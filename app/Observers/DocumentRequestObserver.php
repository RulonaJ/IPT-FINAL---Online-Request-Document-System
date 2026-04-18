<?php

namespace App\Observers;

use App\Models\DocumentRequest;
use App\Mail\RequestStatusUpdated;
use Illuminate\Support\Facades\Mail;

class DocumentRequestObserver
{
    public function updated(DocumentRequest $documentRequest): void
    {
        if ($documentRequest->wasChanged('status')) {
            Mail::to($documentRequest->user->email)->send(new RequestStatusUpdated($documentRequest));
        }
    }
}
