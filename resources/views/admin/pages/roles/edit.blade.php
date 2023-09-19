@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Role /</span> Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Edit</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.role.update', $role->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="">Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="name" value="{{ $role->name }}">
          @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Desc <span class="text-danger">*</span></label>
          <textarea class="form-control" name="desc" rows="3">{{ $role->desc }}</textarea>
          @error('desc')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <div>
            @foreach($permissions as $permission)
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $permission->id }}"  {{ in_array($permission->id, $role->permissions->pluck('id')->toArray()) ? 'checked' : '' }}>
                <label class="form-check-label">{{ $permission->name }}</label>
              </div>
            @endforeach
          </div>
        </div>
        <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</div>
@endsection