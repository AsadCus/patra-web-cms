@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Role 
    @if(auth()->user()->hasPermission('role-create'))
    <a href="{{ route('admin.role.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Role</a>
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
            <th>Desc</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($roles as $role)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $role->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $role->desc ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($role->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') ?? '-' }}</td>
              <td>
                <form action="{{ route('admin.role.destroy', $role->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('role-show'))
                  <a href="{{ route('admin.role.show', $role->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('role-edit'))
                  <a href="{{ route('admin.role.edit', $role->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('role-delete'))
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