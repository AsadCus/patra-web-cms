@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Process Owner /</span> Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Edit</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.process-owner.update', $processOwner->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="">Division <span class="text-danger">*</span></label>
          <select class="form-select" name="division_id">
            <option disabled selected>Open this select menu</option>
            @foreach($divisions as $division)
              <option value="{{ $division->id }}" @if($processOwner->division_id == $division->id)@selected(true)@endif>{{ $division->name }}</option>
            @endforeach
          </select>
          @error('division_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="name" value="{{ $processOwner->name }}">
          @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" value="{{ $processOwner->email }}">
          @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Password</label>
          <input type="text" class="form-control" name="password">
          @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <a href="{{ route('admin.process-owner.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</div>
@endsection