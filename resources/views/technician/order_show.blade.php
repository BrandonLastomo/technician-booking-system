@extends('layouts.app')

@section('content')
<h3>Order Details</h3>

<p><strong>Customer:</strong> {{ $order->customer->name }}</p>
<p><strong>Item:</strong> {{ $order->item_type }}</p>
<p><strong>Description:</strong> {{ $order->description }}</p>
<p><strong>Date:</strong> {{ $order->booking_date }}</p>

<form method="POST" action="/technician/order/{{ $order->id }}/accept">
@csrf
<button class="btn btn-success">Accept</button>
</form>

<form method="POST" action="/technician/order/{{ $order->id }}/reject" class="mt-2">
@csrf
<button class="btn btn-danger">Reject</button>
</form>

@endsection
