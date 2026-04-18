<?php

namespace App\Policies;

use App\Models\DocumentRequest;
use App\Models\User;

class DocumentRequestPolicy
{
    public function view(User $user, DocumentRequest $documentRequest): bool
    {
        return $user->id === $documentRequest->user_id || $user->hasAnyRole(['admin', 'staff']);
    }

    public function update(User $user, DocumentRequest $documentRequest): bool
    {
        return $user->hasAnyRole(['admin', 'staff']);
    }
}
