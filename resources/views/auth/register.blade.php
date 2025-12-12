@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
  <div class="col-md-6">

    <h3>Register</h3>

    <form method="POST" action="/register">
      @csrf

      <div class="mb-3">
        <label>Name</label>
        <input name="name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Email</label>
        <input name="email" type="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Password</label>
        <input name="password" type="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Confirm Password</label>
        <input name="password_confirmation" type="password" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Register As</label>
        <select name="role" class="form-control" id="roleSelect">
          <option value="user">User</option>
          <option value="technician">Technician</option>
        </select>
      </div>

      <div class="mb-3" id="categorySelect" style="display:none">
        <label>Technician Category</label>
        <select name="category_id" class="form-control">
          @foreach($categories as $c)
            <option value="{{ $c->id }}">{{ $c->name }}</option>
          @endforeach
        </select>
      </div>

      <button class="btn btn-primary w-100">Register</button>

    </form>
  </div>
</div>

<script>
document.getElementById('roleSelect').addEventListener('change', function() {
    document.getElementById('categorySelect').style.display =
        this.value === 'technician' ? 'block' : 'none';
});
</script>
@endsection
