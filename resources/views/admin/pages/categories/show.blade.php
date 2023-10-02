@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Kategori Tiket /</span> Show
    <a href="{{ route('admin.category.index') }}" class="btn btn-secondary float-end"><i class="fa fa-arrow-left"></i>&nbsp; Back</a>
  </h4>
  <div class="card">
    {{-- <div class="card-header d-flex justify-content-between align-items-center"> --}}
      {{-- <h5 class="mb-0">Show</h5> --}}
    {{-- </div> --}}
    <div class="card-body">
      <dl class="row">
        <dt class="col-sm-3">Name</dt>
        <dd class="col-sm-9">{{ $category->name }}</dd>
      
        <dt class="col-sm-3">Acronym</dt>
        <dd class="col-sm-9">{{ $category->acronym }}</dd>

        <dt class="col-sm-3">Icon URL</dt>
        <dd class="col-sm-9">{!! $category->icon_url !!}</dd>

        <dt class="col-sm-3">Option</dt>
        <dd class="col-sm-9">
          <div>
            <div class="form-check">
              <input disabled class="form-check-input" type="checkbox" name="input_location" value="1" @if($category->input_location == 1)@checked(true)@endif>
              <label class="form-check-label">Input Location</label>
            </div>
            <div class="form-check">
              <input disabled class="form-check-input" type="checkbox" name="input_file" value="1" @if($category->input_file == 1)@checked(true)@endif>
              <label class="form-check-label">Input File</label>
            </div>
            <div class="form-check">
              <input disabled class="form-check-input" type="checkbox" name="input_number_plate" value="1" @if($category->input_number_plate == 1)@checked(true)@endif>
              <label class="form-check-label">Input Number Plate</label>
            </div>
            <div class="form-check">
              <input disabled class="form-check-input" type="checkbox" name="input_driver_code" value="1" @if($category->input_driver_code == 1)@checked(true)@endif>
              <label class="form-check-label">Input Driver Code</label>
            </div>
          </div>
        </dd>

        <dt class="col-sm-3">Created At</dt>
        <dd class="col-sm-9">{{ \Carbon\Carbon::parse($category->created_at)->format('j M Y') }}</dd>

        {{-- <dt class="col-sm-3">Updated At</dt>
        <dd class="col-sm-9">{{ \Carbon\Carbon::parse($category->updated_at)->format('j M Y') }}</dd> --}}
      </dl>
    </div>
  </div>
</div>
@endsection