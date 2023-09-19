@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Vehicle</h4>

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

  <div class="card">
    <div class="card-header d-flex justify-content-between p-3">
      <div class="col-md-10">
        <a href="{{ route('admin.vehicle.create') }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-plus"></i></a>
      </div>
      <div class="col-md-2">
        <input type="text" class="form-control" name="name">
      </div>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>No.</th>
            <th>Actions</th>
            <th>Attachment</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Number Plate</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
          @forelse($vehicles as $vehicle)
            <tr>
              <td>{{ $vehicles->firstItem() + $loop->index }}</td>
              <td>
                <form action="{{ route('admin.vehicle.destroy', $vehicle->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <a href="{{ route('admin.vehicle.show', $vehicle->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  <a href="{{ route('admin.vehicle.edit', $vehicle->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                  <button type="button" class="btn btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
              <td>
                @foreach($vehicle->fileUpload->attachments->take(1) as $attachment)
                  <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100">
                @endforeach
              </td>
              <td>{{ $vehicle->name }}</td>
              <td>{{ $vehicle->brand }}</td>
              <td>{{ $vehicle->number_plate }}</td>
              <td>{{ $vehicle->created_at }}</td>
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="7">No records found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer p-3">
      @if($vehicles->hasPages())
        {{ $vehicles->links('pagination::bootstrap-4') }}
      @else
        <div class="text-end">No more records</div>
      @endif
    </div>
  </div>
</div>
@endsection