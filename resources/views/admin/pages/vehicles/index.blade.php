@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Vehicle <a href="{{ route('admin.vehicle.create') }}" class="btn btn-primary float-end">Add <i class="fa-solid fa-plus"></i></a></h4>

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
    <div class="table-responsive text-nowrap p-4">
      <table class="table table-borderless row-border hover" id="table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Actions</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Number Plate</th>
            <th>Tanggal Dibuat</th>
          </tr>
        </thead>
        <tbody>
          @foreach($vehicles as $vehicle)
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
              <td>{{ $vehicle->name }}</td>
              <td>{{ $vehicle->brand }}</td>
              <td>{{ $vehicle->number_plate }}</td>
              <td>{{ $vehicle->created_at }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection