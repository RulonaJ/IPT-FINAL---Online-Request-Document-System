<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Request Receipt - {{ $documentRequest->reference_number }}</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 100%; max-width: 800px; margin: 0 auto; }
        .header { text-align: center; margin-bottom: 20px; }
        .details { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .details td { padding: 8px; border: 1px solid #ddd; }
        .label { font-weight: bold; background: #f5f5f5; width: 30%; }
        .footer { margin-top: 30px; text-align: center; font-size: 12px; }
        .qr-code { text-align: center; margin: 20px 0; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>{{ config('app.name') }}</h2>
            <h3>Document Request Receipt</h3>
        </div>

        <table class="details">
            <tr>
                <td class="label">Reference Number</td>
                <td>{{ $documentRequest->reference_number }}</td>
            </tr>
            <tr>
                <td class="label">Student Name</td>
                <td>{{ $documentRequest->user->name }}</td>
            </tr>
            <tr>
                <td class="label">Email</td>
                <td>{{ $documentRequest->user->email }}</td>
            </tr>
            <tr>
                <td class="label">Document Type</td>
                <td>{{ $documentRequest->documentType->name }}</td>
            </tr>
            <tr>
                <td class="label">Purpose</td>
                <td>{{ $documentRequest->purpose }}</td>
            </tr>
            <tr>
                <td class="label">Status</td>
                <td>{{ ucfirst($documentRequest->status) }}</td>
            </tr>
            <tr>
                <td class="label">Date Submitted</td>
                <td>{{ $documentRequest->created_at->format('F d, Y') }}</td>
            </tr>
            @if($documentRequest->admin_remarks)
            <tr>
                <td class="label">Remarks</td>
                <td>{{ $documentRequest->admin_remarks }}</td>
            </tr>
            @endif
        </table>

        <div class="qr-code">
            <p>Scan to open request tracking:</p>
            <img src="data:image/png;base64,{{ $documentRequest->qr_code_base64 }}" alt="QR Code">
        </div>

        <div class="footer">
            <p>This is a system-generated receipt. For inquiries, please contact the registrar's office.</p>
        </div>
    </div>
</body>
</html>
