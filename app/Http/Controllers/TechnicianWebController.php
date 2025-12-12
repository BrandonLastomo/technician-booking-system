<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TechnicianWebController extends Controller
{
    // ======= TECHNICIAN DASHBOARD =======
    public function dashboard()
    {
        $bookings = Booking::where('technician_id', Auth::id())
                         ->orderBy('created_at', 'desc')
                         ->get();

        return view('technician.dashboard', compact('bookings'));
    }

    // ======= SHOW ORDER =======
    public function show(Booking $booking)
    {
        if ($booking->technician_id !== Auth::id()) {
            abort(403);
        }

        return view('technician.booking_show', compact('booking'));
    }

    // ======= ACCEPT ORDER =======
    public function accept(Booking $booking)
    {
        if ($booking->technician_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'process']);
        return redirect()->back()->with('success', 'Order accepted!');
    }

    // ======= REJECT ORDER =======
    public function reject(Booking $booking)
    {
        if ($booking->technician_id !== Auth::id()) {
            abort(403);
        }

        $booking->update(['status' => 'rejected']);
        return redirect()->back()->with('success', 'Order rejected!');
    }
}
