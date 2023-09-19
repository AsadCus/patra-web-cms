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
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td>Name</td>
            <td>{{ $role->name }}</td>
          </tr>
          <tr>
            <td>Desc</td>
            <td>{{ $role->desc }}</td>
          </tr>
          <tr>
            <td>Permission</td>
            <td>
              <div>
                @foreach($permissions as $permission)
                  <div class="form-check">
                    <input disabled class="form-check-input" type="checkbox" name="input_location" value="1" {{ in_array($permission->id, $role->permissions->pluck('id')->toArray()) ? 'checked' : '' }}>
                    <label class="form-check-label">{{ $permission->name }}</label>
                  </div>
                @endforeach
              </div>
            </td>
          </tr>
          <tr>
            <td>Created At</td>
            <td>{{ $role->created_at }}</td>
          </tr>
        </tbody>
      </table>
      <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection