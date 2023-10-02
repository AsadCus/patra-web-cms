@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Driver /</span> Show
    <a href="{{ route('admin.driver.index') }}" class="btn btn-secondary float-end"><i class="fa fa-arrow-left"></i>&nbsp; Back</a>
  </h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      {{-- <h5 class="mb-0">Show</h5> --}}
    </div>
    <div class="card-body">
      <dl class="row">
        <dt class="col-sm-3">Name</dt>
        <dd class="col-sm-9">{{ $driver->user->name }}</dd>
      
        <dt class="col-sm-3">Email</dt>
        <dd class="col-sm-9">{{ $driver->user->email }}</dd>

        <dt class="col-sm-3">Phone Number</dt>
        <dd class="col-sm-9">{{ $driver->user->phone_number }}</dd>

        <dt class="col-sm-3">Gender</dt>
        <dd class="col-sm-9">{{ $driver->user->gender }}</dd>

        <dt class="col-sm-3">Attachment</dt>
        <dd class="col-sm-9">
          <div class="d-flex flex-wrap gap-2">
            @foreach($driver->fileUpload->attachments as $attachment)
              <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100">
            @endforeach
          </div>
        </dd>
        
        <dt class="col-sm-3">Created At</dt>
        <dd class="col-sm-9">{{ $driver->created_at }}</dd>

        <dt class="col-sm-3">Updated At</dt>
        <dd class="col-sm-9">{{ $driver->updated_at }}</dd>
      </dl>
    </div>
  </div>
</div>
@endsection