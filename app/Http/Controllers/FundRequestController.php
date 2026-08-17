<?php

namespace App\Http\Controllers;

use App\Models\FundRequest;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use App\Exports\FundRequestExport;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class FundRequestController extends Controller
{
    public function index(): View
    {
        $fundRequests = FundRequest::with('user')->latest()->paginate(10);
        return view('fund_requests.index', compact('fundRequests'));
    }

    public function create(): View
    {
        return view('fund_requests.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount'         => ['required', 'numeric', 'min:0'],
            'purpose'        => ['required', 'string', 'max:255'],
        ]);

        FundRequest::create([
            'user_id'        => auth()->id(),
            'amount'         => $validated['amount'],
            'purpose'        => $validated['purpose'],
            'status'         => 'pending',
        ]);

        return redirect('/fund_requests')->with('success', 'Pengajuan dana berhasil dikirim.');
    }

    public function updateStatus(Request $request, FundRequest $fundRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $fundRequest->update(['status' => $validated['status']]);
        return redirect('/fund_requests')->with('success', "Pengajuan dana berhasil di-{$validated['status']}.");
    }

    public function exportExcel(): BinaryFileResponse
    {
        $fileName = 'Laporan_Keuangan_' . now()->format('Y-m-d_His') . '.xlsx';
        return Excel::download(new FundRequestExport, $fileName);
    }
}