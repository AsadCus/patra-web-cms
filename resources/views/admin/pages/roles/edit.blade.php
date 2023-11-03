@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.loading-overlay')
  @include('admin.templates.plugins.select2')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.role.index') }}" class="text-muted">Role</a></span> / Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.role.update', $role->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label" for="">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" value="{{ $role->name }}" placeholder="Name">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Desc <span class="text-danger">*</span></label>
              <textarea class="form-control" name="desc" rows="3" placeholder="Desc">{{ $role->desc }}</textarea>
              @error('desc')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Permissions <span class="text-danger">*</span></label>
              <select class="form-select select2" name="permissions[]" multiple>
                @foreach($permissions as $permission)
                  <option value="{{ $permission->id }}"
                    @foreach($role->permissions as $permission2)
                      @if($permission2->id == $permission->id)@selected(true)@endif
                    @endforeach
                  >{{ $permission->name }}</option>
                @endforeach
              </select>
              @error('permissions')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection