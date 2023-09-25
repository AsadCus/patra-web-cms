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
      <dl class="row">
        <dt class="col-sm-3">Name</dt>
        <dd class="col-sm-9">{{ $division->name }}</dd>
      
        <dt class="col-sm-3">Desc</dt>
        <dd class="col-sm-9">{{ $division->desc }}</dd>

        <dt class="col-sm-3">Created At</dt>
        <dd class="col-sm-9">{{ $division->created_at }}</dd>

        <dt class="col-sm-3">Updated At</dt>
        <dd class="col-sm-9">{{ $division->updated_at }}</dd>
      </dl>
      <a href="{{ route('admin.division.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection