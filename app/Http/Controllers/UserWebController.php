<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserWebController extends Controller
{
    // ======= USER WELCOME =======
    public function home()
    {
        $categories = Category::all();
        return view('user.categories', compact('categories'));
    }

    // ======= TECHNICIANS BY CATEGORY =======
    public function technicians(Category $category)
    {
        $technicians = User::where('role', 'technician')
                           ->where('category_id', $category->id)
                           ->get();

        return view('user.technicians', compact('category', 'technicians'));
    }

    // ======= BOOKING FORM =======
    public function showBookingForm(User $technician)
    {
        return view('user.booking', compact('technician'));
    }

    // ======= STORE BOOKING =======
    public function storeBooking(Request $request)
    {
        $request->validate([
            'technician_id' => 'required|exists:users,id',
            'item_type'     => 'required|string',
            'description'   => 'required|string',
            'booking_date'  => 'required|date'
        ]);

        Booking::create([
            'customer_id'   => Auth::id(),
            'technician_id' => $request->technician_id,
            'item_type'     => $request->item_type,
            'description'   => $request->description,
            'booking_date'  => $request->booking_date,
            'status'        => 'pending',
        ]);

        return redirect()->route('user.history')->with('success', 'Booking created!');
    }

    // ======= VIEW BOOKING HISTORY =======
    public function history()
    {
        $bookings = Booking::with('technician')
                           ->where('customer_id', Auth::id())
                           ->orderBy('created_at', 'desc')
                           ->get();

        return view('user.history', compact('bookings'));
    }

    // ======= SHOW BOOKING DETAIL =======
    public function showBooking(Booking $booking)
    {
        if ($booking->customer_id !== Auth::id()) {
            abort(403);
        }

        return view('user.booking_show', compact('booking'));
    }
}
