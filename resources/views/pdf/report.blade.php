<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Document Requests Report</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>{{ config('app.name') }}</h2>
        <h3>Document Requests Report</h3>
        <p>Generated on: {{ now()->format('F d, Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Reference</th>
                <th>Student</th>
                <th>Document Type</th>
                <th>Purpose</th>
                <th>Status</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach($requests as $req)
            <tr>
                <td>{{ $req->reference_number }}</td>
                <td>{{ $req->user->name }}</td>
                <td>{{ $req->documentType->name }}</td>
                <td>{{ Str::limit($req->purpose, 30) }}</td>
                <td>{{ ucfirst($req->status) }}</td>
                <td>{{ $req->created_at->format('M d, Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
