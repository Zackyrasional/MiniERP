<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use App\Models\FundRequest;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $startOfMonth = now()->startOfMonth();
        $endOfMonth   = now()->endOfMonth();

        // 1. Total Delivery Order bulan ini
        $totalDoThisMonth = DeliveryOrder::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->count();

        // 2. Total nominal Fund Request approved bulan ini
        $totalApprovedFund = FundRequest::where('status', 'approved')
            ->whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        // 3. Jumlah DO per status bulan ini (untuk pie chart)
        $doStatusCounts = DeliveryOrder::whereBetween('created_at', [$startOfMonth, $endOfMonth])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Pastikan semua status tetap muncul walau datanya 0
        $chartData = [
            'pending'    => $doStatusCounts->get('pending', 0),
            'in_transit' => $doStatusCounts->get('in_transit', 0),
            'delivered'  => $doStatusCounts->get('delivered', 0),
        ];

        return view('dashboard', [
            'totalDoThisMonth'   => $totalDoThisMonth,
            'totalApprovedFund'  => $totalApprovedFund,
            'chartLabels'        => array_keys($chartData),
            'chartValues'        => array_values($chartData),
        ]);
    }
}