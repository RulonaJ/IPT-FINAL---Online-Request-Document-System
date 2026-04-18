<?php

namespace App\Http\Controllers;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        if ($user->hasAnyRole(['admin', 'staff'])) {
            $baseQuery = DocumentRequest::query();

            return view('dashboard', [
                'user' => $user,
                'isManagementView' => true,
                'stats' => [
                    'total' => (clone $baseQuery)->count(),
                    'pending' => (clone $baseQuery)->status('pending')->count(),
                    'processing' => (clone $baseQuery)->status('processing')->count(),
                    'completed' => (clone $baseQuery)->status('completed')->count(),
                ],
                'recentRequests' => DocumentRequest::with(['user', 'documentType'])
                    ->latest()
                    ->take(5)
                    ->get(),
                'documentTypeCount' => DocumentType::count(),
            ]);
        }

        $requestQuery = $user->documentRequests();

        return view('dashboard', [
            'user' => $user,
            'isManagementView' => false,
            'stats' => [
                'total' => (clone $requestQuery)->count(),
                'pending' => (clone $requestQuery)->where('status', 'pending')->count(),
                'processing' => (clone $requestQuery)->where('status', 'processing')->count(),
                'completed' => (clone $requestQuery)->where('status', 'completed')->count(),
            ],
            'recentRequests' => $user->documentRequests()
                ->with('documentType')
                ->latest()
                ->take(5)
                ->get(),
            'documentTypeCount' => DocumentType::count(),
        ]);
    }
}
