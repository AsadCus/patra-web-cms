@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.role.index') }}" class="text-muted">Show</a></span> / Edit</h4>

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $role->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Desc:</td>
                <td>{{ $role->desc ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Permission:</td>
                <td>
                  @foreach($permissions as $permission)
                    <span class="badge bg-primary">{{ $permission->name }}</span>
                  @endforeach
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ $role->created_at ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ $role->updated_at ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.role.index') }}" class="btn btn-secondary">Back</a>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection