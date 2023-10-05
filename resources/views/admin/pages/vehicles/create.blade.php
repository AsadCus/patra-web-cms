@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.loading-overlay')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Vehicle /</span> Create</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Create</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.vehicle.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" placeholder="Name">
            @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Vehicle Type <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="vehicle_type" placeholder="Vehicle Type">
            @error('vehicle_type')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Model <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="model" placeholder="Model">
            @error('model')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Brand <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="brand" placeholder="Brand">
            @error('brand')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="number_plate" placeholder="Number Plate">
            @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Production Year <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="production_year" placeholder="Production Year">
            @error('production_year')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Attachment <span class="text-danger">*</span></label>
          <div class="drag-drop-image-uploader"></div>
          @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <a href="{{ route('admin.vehicle.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script type="text/javascript">
  $(document).ready(function(){
    $('.drag-drop-image-uploader').imageUploader({
      imagesInputName: 'attachment',
    });
  });
</script>
@endpush