@extends('layouts.app')

@section('content')
<h3>Booking History</h3>

@foreach($bookings as $b)
<div class="card mb-3">
  <div class="card-body">
    <h5>{{ $b->item_type }}</h5>
    <p>Status: {{ $b->status }}</p>
    <a href="/history/{{ $b->id }}" class="btn btn-primary">View</a>
  </div>
</div>
@endforeach

@endsection
