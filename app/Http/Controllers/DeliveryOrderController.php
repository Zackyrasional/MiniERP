<?php

namespace App\Http\Controllers;

use App\Models\DeliveryOrder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Barryvdh\DomPDF\Facade\Pdf;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Storage;

class DeliveryOrderController extends Controller
{
    public function index(): View
    {
        $deliveryOrders = DeliveryOrder::with('user')->latest()->paginate(10);
        return view('delivery_orders.index', compact('deliveryOrders'));
    }

    public function create(): View
    {
        return view('delivery_orders.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'driver_name'    => ['required', 'string', 'max:255'],
            'truck_plate'    => ['required', 'string', 'max:20'],
            'destination'    => ['required', 'string', 'max:255'],
            'gross'          => ['nullable', 'integer', 'min:0'],
            'tara'           => ['nullable', 'integer', 'min:0'],
            'netto'          => ['nullable', 'integer', 'min:0'],
            'document_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], // Max 5MB
        ]);

        $imagePath = null;
        if ($request->hasFile('document_image')) {
            // Menyimpan gambar ke folder public/documents
            $imagePath = $request->file('document_image')->store('documents', 'public');
        }

        DeliveryOrder::create([
            'user_id'        => auth()->id(),
            'driver_name'    => $validated['driver_name'],
            'truck_plate'    => $validated['truck_plate'],
            'destination'    => $validated['destination'],
            'document_image' => $imagePath,
            'gross'          => $validated['gross'],
            'tara'           => $validated['tara'],
            'netto'          => $validated['netto'],
            'status'         => 'pending',
        ]);

        return redirect('/delivery_orders')->with('success', 'Surat Jalan berhasil dibuat beserta dokumennya.');
    }

    public function updateStatus(Request $request, DeliveryOrder $deliveryOrder): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,in_transit,delivered'],
        ]);

        $deliveryOrder->update(['status' => $validated['status']]);
        
        return redirect('/delivery_orders')->with('success', "Status pengiriman diperbarui!");
    }

    public function printPdf(DeliveryOrder $deliveryOrder): Response
    {
        $deliveryOrder->load('user');
        $pdf = Pdf::loadView('delivery_orders.pdf', ['deliveryOrder' => $deliveryOrder])
                  ->setPaper('a4', 'portrait');
        
        return $pdf->stream("Surat-Jalan-DO-{$deliveryOrder->id}.pdf");
    }

    public function destroy(DeliveryOrder $deliveryOrder): RedirectResponse
    {
        if ($deliveryOrder->document_image) {
            Storage::disk('public')->delete($deliveryOrder->document_image);
        }
        $deliveryOrder->delete();
        return redirect('/delivery_orders')->with('success', 'Surat Jalan dihapus.');
    }
}