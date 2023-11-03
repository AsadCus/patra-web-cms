@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.loading-overlay')
  @include('admin.templates.plugins.select2')
  @include('admin.templates.plugins.year-selector')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.vehicle.index') }}" class="text-muted">Vehicle</a></span> / Create</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.vehicle.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
              <label class="form-label" for="">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" placeholder="Name">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="number_plate" placeholder="Number Plate">
              @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Production Year <span class="text-danger">*</span></label>
              <select class="form-select select2" name="production_year" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach(range(date('Y'), 1900) as $year)
                  <option value="{{ $year }}">{{ $year }}</option>
                @endforeach
              </select>
              @error('production_year')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Vehicle Type <span class="text-danger">*</span></label>
              <select class="form-select select3" name="vehicle_type" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($vehicleTypes as $vehicleType)
                  <option value="{{ $vehicleType->vehicle_type }}">{{ $vehicleType->vehicle_type }}</option>
                @endforeach
              </select>
              @error('vehicle_type')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Model <span class="text-danger">*</span></label>
              <select class="form-select select3" name="model" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($models as $model)
                  <option value="{{ $model->model }}">{{ $model->model }}</option>
                @endforeach
              </select>
              @error('model')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Brand <span class="text-danger">*</span></label>
              <select class="form-select select3" name="brand" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($brands as $brand)
                  <option value="{{ $brand->brand }}">{{ $brand->brand }}</option>
                @endforeach
              </select>
              @error('brand')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Attachment (Optional)</label>
              <div class="drag-drop-image-uploader"></div>
              @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.vehicle.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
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