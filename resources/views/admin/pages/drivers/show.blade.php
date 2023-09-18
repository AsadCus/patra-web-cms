@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Driver /</span> Show</h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td>Name</td>
            <td>{{ $driver->user->name }}</td>
          </tr>
          <tr>
            <td>Email</td>
            <td>{{ $driver->user->email }}</td>
          </tr>
          <tr>
            <td>Driver Code</td>
            <td>{{ $driver->driver_code }}</td>
          </tr>
          <tr>
            <td>Attachment</td>
            <td class="p-3">
              @foreach($driver->fileUpload->attachments as $attachment)
                <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100">
              @endforeach
            </td>
          </tr>
          <tr>
            <td>Created At</td>
            <td>{{ $driver->created_at }}</td>
          </tr>
        </tbody>
      </table>
      <a href="{{ route('admin.driver.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection