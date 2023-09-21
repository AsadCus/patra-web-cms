@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Admin <a href="{{ route('admin.admin.create') }}" class="btn btn-primary float-end">Add <i class="fa-solid fa-plus"></i></a></h4>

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
            <th>Email</th>
            <th>Tanggal Dibuat</th>
          </tr>
        </thead>
        <tbody>
          @foreach($admins as $admin)
            <tr>
              <td>{{ $admins->firstItem() + $loop->index }}</td>
              <td>
                <form action="{{ route('admin.admin.destroy', $admin->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <a href="{{ route('admin.admin.show', $admin->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  <a href="{{ route('admin.admin.edit', $admin->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                  <button type="button" class="btn btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
              <td>{{ $admin->name }}</td>
              <td>{{ $admin->email }}</td>
              <td>{{ $admin->created_at->setTimezone('Asia/Jakarta') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection