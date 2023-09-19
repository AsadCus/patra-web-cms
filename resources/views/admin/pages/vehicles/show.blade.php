@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Vehicle /</span> Show</h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td>Name</td>
            <td>{{ $vehicle->name }}</td>
          </tr>
          <tr>
            <td>Vehicle Type</td>
            <td>{{ $vehicle->vehicle_type }}</td>
          </tr>
          <tr>
            <td>Production Year</td>
            <td>{{ $vehicle->production_year }}</td>
          </tr>
          <tr>
            <td>Model</td>
            <td>{{ $vehicle->model }}</td>
          </tr>
          <tr>
            <td>Brand</td>
            <td>{{ $vehicle->brand }}</td>
          </tr>
          <tr>
            <td>Number Plate</td>
            <td>{{ $vehicle->number_plate }}</td>
          </tr>
          <tr>
            <td>Attachment</td>
            <td class="p-3">
              @foreach($vehicle->fileUpload->attachments as $attachment)
                <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100">
              @endforeach
            </td>
          </tr>
          <tr>
            <td>Created At</td>
            <td>{{ $vehicle->created_at }}</td>
          </tr>
        </tbody>
      </table>
      <a href="{{ route('admin.vehicle.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection