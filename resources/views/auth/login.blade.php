@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-5">

    <h3>Login</h3>

    <form method="POST" action="/login">
      @csrf
      
      <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>

      <button class="btn btn-primary w-100">Login</button>

    </form>

  </div>
</div>
@endsection
