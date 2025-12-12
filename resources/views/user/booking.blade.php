@extends('layouts.app')

@section('content')
<h3>Book Technician: {{ $technician->name }}</h3>

<form method="POST" action="/book">
@csrf

<input type="hidden" name="technician_id" value="{{ $technician->id }}">

<div class="mb-3">
  <label>Item Type</label>
  <input name="item_type" class="form-control" required>
</div>

<div class="mb-3">
  <label>Description</label>
  <textarea name="description" class="form-control" required></textarea>
</div>

<div class="mb-3">
  <label>Booking Date</label>
  <input name="booking_date" type="date" class="form-control" required>
</div>

<button class="btn btn-primary">Submit Booking</button>

</form>
@endsection
