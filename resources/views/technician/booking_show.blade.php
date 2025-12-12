@extends('layouts.app')

@section('content')
<h3>Order Details</h3>
@if (session()->has('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@elseif (session()->has('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<p><strong>Customer:</strong> {{ $booking->customer->name }}</p>
<p><strong>Item:</strong> {{ $booking->item_type }}</p>
<p><strong>Description:</strong> {{ $booking->description }}</p>
<p><strong>Date:</strong> {{ $booking->booking_date }}</p>

@if (session()->has('success') || session()->has('error'))
    <form method="POST" action="/technician/booking/{{ $booking->id }}/accept">
    @csrf
    <button type="submit" class="btn btn-success">Accept</button>
    </form>

    <form method="POST" action="/technician/booking/{{ $booking->id }}/reject" class="mt-2">
    @csrf
    <button type="submit" class="btn btn-danger">Reject</button>
    </form>
@else
    <p><strong>Status:</strong> {{ $booking->status }}</p>
@endif
@endsection
