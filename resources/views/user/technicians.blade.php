@extends('layouts.app')

@section('content')
<h3>Technicians for {{ $category->name }}</h3>

<div class="row">
@foreach($technicians as $t)
  <div class="col-md-4">
    <div class="card mb-3">
      <div class="card-body">
        <h5>{{ $t->name }}</h5>
        <p>{{ $t->email }}</p>

        <a href="/book/{{ $t->id }}" class="btn btn-success">Book</a>
      </div>
    </div>
  </div>
@endforeach
</div>
@endsection
