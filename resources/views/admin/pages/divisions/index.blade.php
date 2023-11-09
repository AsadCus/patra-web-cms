@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Division
    @if(auth()->user()->hasPermission('division-create'))
    <a href="{{ route('admin.division.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Division</a>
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
            <th>Acronym</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($divisions as $division)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $division->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;"><span class="badge bg-primary">{{ $division->acronym ?? '-' }}</span></td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($division->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              <td>
                <form action="{{ route('admin.division.destroy', $division->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('division-show'))
                  <a href="{{ route('admin.division.show', $division->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('division-edit'))
                  <a href="{{ route('admin.division.edit', $division->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                  @endif
                  @if(auth()->user()->hasPermission('division-delete'))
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