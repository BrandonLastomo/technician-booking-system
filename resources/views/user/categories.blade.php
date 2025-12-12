@extends('layouts.app')

@section('content')
<h3>Service Categories</h3>

<div class="row">
@foreach($categories as $c)
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>{{ $c->name }}</h5>
        <a href="/technicians/{{ $c->id }}" class="btn btn-primary">View Technicians</a>
      </div>
    </div>
  </div>
@endforeach
</div>
@endsection
