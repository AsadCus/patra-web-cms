@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Driver 
    @if(auth()->user()->hasPermission('driver-create'))
    <a href="{{ route('admin.driver.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Driver</a>
    @endif
  </h4>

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
    <div class="text-nowrap p-4">
      <table class="table row-border hover compact datatable" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Gender</th>
            <th>Driver Code</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($drivers as $driver)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $driver->user->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $driver->user->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $driver->user->phone_number ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $driver->user->gender ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;"><span class="badge bg-primary">{{ $driver->driver_code ?? '-' }}</span></td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($driver->user->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($driver->user->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') ?? '-' }}</td>
              <td>
                <form action="{{ route('admin.driver.destroy', $driver->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('driver-show'))
                  <a href="{{ route('admin.driver.show', $driver->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('driver-edit'))
                  <a href="{{ route('admin.driver.edit', $driver->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('driver-delete'))
                  <button type="button" class="btn btn-sm btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                  @endif
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection