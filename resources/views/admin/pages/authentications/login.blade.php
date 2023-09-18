@extends('admin.templates.authentications')
@section('title')
@section('content')
<div class="card">
  <div class="card-body">
    <div class="app-brand justify-content-center mb-3">
      <img src="{{ asset('PRIMA.png') }}" class="" width="150" alt="">
    </div>
    <p class="mb-4">Please sign-in to your account</p>
    <form action="{{ route('admin.post-login') }}" method="POST" class="mb-3" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" name="email" placeholder="" autofocus>
      </div>
      <div class="mb-3 form-password-toggle">
        <label class="form-label">Password <span class="text-danger">*</span></label>
        <input type="password" class="form-control" name="password" placeholder="" autofocus>
      </div>
      <div class="mb-3">
        <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
      </div>
    </form>
  </div>
</div>
@endsection