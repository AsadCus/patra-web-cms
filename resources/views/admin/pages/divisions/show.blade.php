@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Division /</span> Show</h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td>Name</td>
            <td>{{ $division->name }}</td>
          </tr>
          <tr>
            <td>Desc</td>
            <td>{{ $division->desc }}</td>
          </tr>
          <tr>
            <td>Created At</td>
            <td>{{ $division->created_at }}</td>
          </tr>
        </tbody>
      </table>
      <a href="{{ route('admin.division.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection