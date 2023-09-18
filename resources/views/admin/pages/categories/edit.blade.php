@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Category /</span> Edit</h4>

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
      <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="">Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="name" value="{{ $category->name }}">
          @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Acronym <span class="text-danger">*</span></label>
          <input type="text" class="form-control form-control-uppercase" name="acronym" value="{{ $category->acronym }}">
          @error('acronym')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Target Time <span class="text-danger">*</span></label>
          <input type="datetime-local" class="form-control" name="target_time" value="{{ $category->target_time }}">
          @error('target_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="input_location" value="1" @if($category->input_location == 1)@checked(true)@endif>
              <label class="form-check-label">Input Location</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="input_file" value="1" @if($category->input_file == 1)@checked(true)@endif>
              <label class="form-check-label">Input File</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="input_number_plate" value="1" @if($category->input_number_plate == 1)@checked(true)@endif>
              <label class="form-check-label">Input Number Plate</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="input_driver_code" value="1" @if($category->input_driver_code == 1)@checked(true)@endif>
              <label class="form-check-label">Input Driver Code</label>
            </div>
          </div>
        </div>
        <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  $(document).ready(function() {
      $('.form-control-uppercase').on('input', function() {
        var inputValue = $(this).val();
        var uppercaseValue = inputValue.toUpperCase();
        $(this).val(uppercaseValue);
      });
    });
</script>
@endpush