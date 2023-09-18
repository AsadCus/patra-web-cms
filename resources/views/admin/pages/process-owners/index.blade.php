@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Process Owner</h4>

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
        <a href="{{ route('admin.process-owner.create') }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-plus"></i></a>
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
            <th>Division</th>
            <th>Name</th>
            <th>Email</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
          @forelse($processOwners as $processOwner)
            <tr>
              <td>{{ $processOwners->firstItem() + $loop->index }}</td>
              <td>
                <form action="{{ route('admin.process-owner.destroy', $processOwner->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <a href="{{ route('admin.process-owner.show', $processOwner->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  <a href="{{ route('admin.process-owner.edit', $processOwner->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                  <button type="button" class="btn btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
              <td>{{ $processOwner->division->name }}</td>
              <td>{{ $processOwner->name }}</td>
              <td>{{ $processOwner->email }}</td>
              <td>{{ $processOwner->created_at }}</td>
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="6">No records found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer p-3">
      @if($processOwners->hasPages())
        {{ $processOwners->links('pagination::bootstrap-4') }}
      @else
        <div class="text-end">No more records</div>
      @endif
    </div>
  </div>
</div>
@endsection