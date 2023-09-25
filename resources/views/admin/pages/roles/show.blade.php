@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Role /</span> Show</h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <dl class="row">
        <dt class="col-sm-3">Name</dt>
        <dd class="col-sm-9">{{ $role->name }}</dd>
      
        <dt class="col-sm-3">Desc</dt>
        <dd class="col-sm-9">{{ $role->desc }}</dd>

        <dt class="col-sm-3">Permission</dt>
        <dd class="col-sm-9">
          <div>
            @foreach($permissions as $permission)
              <div class="form-check">
                <input disabled class="form-check-input" type="checkbox" name="" value="1" {{ in_array($permission->id, $role->permissions->pluck('id')->toArray()) ? 'checked' : '' }}>
                <label class="form-check-label">{{ $permission->name }}</label>
              </div>
            @endforeach
          </div>
        </dd>

        <dt class="col-sm-3">Created At</dt>
        <dd class="col-sm-9">{{ $role->created_at }}</dd>

        <dt class="col-sm-3">Updated At</dt>
        <dd class="col-sm-9">{{ $role->updated_at }}</dd>
      </dl>
      <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection