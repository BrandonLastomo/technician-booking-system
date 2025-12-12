<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    /**
     * Create invoice after booking is completed
     */
    public function store(Request $request)
    {
        $request->validate([
            'booking_id'   => 'required|exists:bookings,id',
            'service_fee'  => 'required|numeric|min:0',
            'parts_fee'    => 'nullable|numeric|min:0',
            'parts_list'   => 'nullable|string',
            'payment_method' => 'nullable|string|max:50'
        ]);

        $booking = Booking::findOrFail($request->booking_id);

        // invoice may only be created by tukang or admin
        if ($request->user()->id !== $booking->tukang_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if ($booking->invoice) {
            return response()->json(['message' => 'Invoice already exists'], 409);
        }

        $total = $request->service_fee + ($request->parts_fee ?? 0);

        $invoice = Invoice::create([
            'booking_id'   => $request->booking_id,
            'invoice_no'   => strtoupper(Str::random(10)),
            'service_fee'  => $request->service_fee,
            'parts_fee'    => $request->parts_fee ?? 0,
            'total_amount' => $total,
            'parts_list'   => $request->parts_list,
            'payment_method' => $request->payment_method,
            'status'       => 'unpaid'
        ]);

        return response()->json($invoice, 201);
    }

    /**
     * Get invoice by booking ID
     */
    public function show($booking_id)
    {
        $invoice = Invoice::where('booking_id', $booking_id)
            ->with('booking')
            ->first();

        if (!$invoice) {
            return response()->json(['message' => 'Invoice not found'], 404);
        }

        return response()->json($invoice);
    }

    /**
     * Mark invoice as paid
     */
    public function markPaid(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        // only customer can mark paid
        if ($request->user()->id !== $invoice->booking->customer_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $invoice->update([
            'status' => 'paid'
        ]);

        return response()->json(['message' => 'Invoice marked as paid', 'invoice' => $invoice]);
    }

    /**
     * Invoice list for logged-in user (customer only)
     */
    public function myInvoices(Request $request)
    {
        $invoices = Invoice::whereHas('booking', function ($q) use ($request) {
                $q->where('customer_id', $request->user()->id);
            })
            ->with('booking.tukang')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($invoices);
    }
}