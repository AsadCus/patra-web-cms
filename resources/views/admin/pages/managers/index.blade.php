@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Manager 
    @if(auth()->user()->hasPermission('manager-create'))
      <a href="{{ route('admin.manager.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Manager</a>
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
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($managers as $manager)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $manager->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $manager->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $manager->phone_number ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $manager->gender ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($manager->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') ?? '-' }}</td>
              <td>
                <form action="{{ route('admin.manager.destroy', $manager->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('manager-show'))
                  <a href="{{ route('admin.manager.show', $manager->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('manager-edit'))
                  <a href="{{ route('admin.manager.edit', $manager->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('manager-delete'))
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