@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.lightbox')
@endpush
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
      <table style="width: 100%;">
        <tbody>
          <tr>
            <td class="align-top" style="width: 25%;">Driver Code:</td>
            <td>{{ $driver->driver_code }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Name:</td>
            <td>{{ $driver->user->name }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Email:</td>
            <td>{{ $driver->user->email }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Phone Number:</td>
            <td>{{ $driver->user->phone_number }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Gender:</td>
            <td>{{ $driver->user->gender }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Attachment:</td>
            <td>
              @foreach($driver->fileUpload->attachments as $attachment)
                <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}"><img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100"></a>
              @endforeach
            </td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Created At:</td>
            <td>{{ $driver->created_at }}</td>
          </tr>
          <tr>
            <td class="align-top" style="width: 25%;">Updated At:</td>
            <td>{{ $driver->updated_at }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection