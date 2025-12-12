<?php

namespace App\Http\Controllers\Api;

use App\Models\Booking;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class BookingController extends Controller
{
    public function store(Request $request){
    $request->validate([
        'technician_id' => 'required|exists:users,id',
        'item_type' => 'required|string',
        'description' => 'required|string',
        'booking_date' => 'required|date',
    ]);

    $booking = Booking::create([
        'customer_id'   => $request->user()->id,
        'technician_id' => $request->technician_id,
        'item_type'     => $request->item_type,
        'description'   => $request->description,
        'booking_date'  => $request->booking_date,
        'status'        => 'pending',
    ]);

    return response()->json($booking, 201);
}


    public function myBookings(Request $request){
        return Booking::with(['technician','invoice'])
            ->where('customer_id',$request->user()->id)
            ->orderBy('created_at','desc')
            ->get();
    }

    public function forTechnician(Request $request){
        return Booking::with(['customer'])
            ->where('technician_id', $request->user()->id)
            ->orderBy('created_at', 'desc')
            ->get();
    }


    public function accept(Request $r,$id){
        $b = Booking::findOrFail($id);
        if($r->user()->id !== $b->technician_id) return response()->json(['message'=>'Unauthorized'],403);
        $b->update(['status'=>'process']);
        return $b;
    }

    public function reject(Request $r,$id){
        $b = Booking::findOrFail($id);
        if($r->user()->id !== $b->technician_id) return response()->json(['message'=>'Unauthorized'],403);
        $b->update(['status'=>'rejected']);
        return $b;
    }

    public function cancel(Request $r,$id){
        $b = Booking::findOrFail($id);
        if($r->user()->id !== $b->customer_id) return response()->json(['message'=>'Unauthorized'],403);
        $b->update(['status'=>'cancelled']);
        return $b;
    }

    public function complete(Request $r,$id){
        $b = Booking::findOrFail($id);
        if($r->user()->id !== $b->customer_id) return response()->json(['message'=>'Unauthorized'],403);
        $b->update(['status'=>'completed']);
        // optionally create invoice automatically (or wait for technician to create)
        return $b;
    }

    public function show(Request $r, $id){
        $b = Booking::with('technician','customer','invoice')->findOrFail($id);
        // authorization omitted for brevity
        return $b;
    }
}