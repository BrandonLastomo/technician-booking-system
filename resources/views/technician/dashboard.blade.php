@extends('layouts.app')

@section('content')
<h3>Incoming Orders</h3>

@foreach($orders as $o)
<div class="card mb-3">
  <div class="card-body">
    <h5>{{ $o->item_type }}</h5>
    <p>{{ $o->description }}</p>
    <p>Date: {{ $o->booking_date }}</p>

    <a href="/technician/order/{{ $o->id }}" class="btn btn-primary">View</a>
  </div>
</div>
@endforeach

@endsection
