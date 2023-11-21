@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Process Owner 
    @if(auth()->user()->hasPermission('process-owner-create'))
    <a href="{{ route('admin.process-owner.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add</a>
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
      <table class="table  row-border hover compact datatable" id="table" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Division</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Gender</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($processOwners as $processOwner)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $processOwner->division->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $processOwner->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $processOwner->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $processOwner->phone_number ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $processOwner->gender ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($processOwner->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') ?? '-' }}</td>
              <td>
                <form action="{{ route('admin.process-owner.destroy', $processOwner->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('process-owner-show'))
                  <a href="{{ route('admin.process-owner.show', $processOwner->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('process-owner-edit'))
                  <a href="{{ route('admin.process-owner.edit', $processOwner->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('process-owner-delete'))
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