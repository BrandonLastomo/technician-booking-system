@extends('layouts.app')

@section('content')
<h3>Incoming Orders</h3>

@foreach($bookings as $b)
<div class="card mb-3">
  <div class="card-body">
    <h5>{{ $b->item_type }}</h5>
    <p>{{ $b->description }}</p>
    <p>Date: {{ $b->booking_date }}</p>

    <a href="/technician/booking/{{ $b->id }}" class="btn btn-primary">View</a>
  </div>
</div>
@endforeach

@endsection
