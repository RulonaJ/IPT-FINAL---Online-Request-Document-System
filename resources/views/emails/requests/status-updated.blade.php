@component('mail::message')
# Request Status Update

Dear {{ $documentRequest->user->name }},

Your document request with reference number **{{ $documentRequest->reference_number }}** has been updated.

**Current Status:** {{ ucfirst($documentRequest->status) }}

@if($documentRequest->admin_remarks)
**Remarks from Staff:** {{ $documentRequest->admin_remarks }}
@endif

@component('mail::button', ['url' => route('requests.show', $documentRequest)])
View Request Details
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
