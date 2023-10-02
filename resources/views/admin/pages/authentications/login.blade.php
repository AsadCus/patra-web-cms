@extends('admin.templates.authentications')
@section('title')
@section('content')
<div class="card">
  <div class="card-body">
    <div class="app-brand justify-content-center mb-3">
      <img src="{{ asset('PRIMA.png') }}" class="" width="150" alt="">
    </div>

    @if(Session::get('success'))
      <div class="alert alert-primary" role="alert">
        {{ Session::get('success') }}
      </div>
    @endif

    @if(Session::get('error'))
      <div class="alert alert-danger" role="alert">
        {{ Session::get('error') }}
      </div>
    @endif

    <form action="{{ route('admin.post-login') }}" method="POST" class="mb-3" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label class="form-label">Email <span class="text-danger">*</span></label>
        <input type="email" class="form-control" name="email" placeholder="Email" autofocus>
        @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <label class="form-label">Password <span class="text-danger">*</span></label>
        <input type="password" class="form-control" name="password" placeholder="Password" autofocus>
        @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
      </div>
      <div class="mb-3">
        <button class="btn btn-primary d-grid w-100" type="submit">Login</button>
      </div>
    </form>
  </div>
</div>
@endsection