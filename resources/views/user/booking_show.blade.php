@extends('layouts.app')

@section('content')
<h3>Booking Details</h3>
<p><strong>Technician:</strong> {{ $booking->technician->name }}</p>
<p><strong>Status:</strong> {{ $booking->status }}</p>

@if($booking->invoice)
<hr>
<h4>Invoice</h4>
<p>Total: Rp {{ $booking->invoice->amount }}</p>
<p>{{ $booking->invoice->details }}</p>
@endif

@endsection
