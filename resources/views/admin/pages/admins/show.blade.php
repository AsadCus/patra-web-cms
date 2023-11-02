@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.lightbox')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.admin.index') }}" class="text-muted">Admin</a></span> / Show</h4>
  
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <table class="mb-3" style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $admin->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Email:</td>
                <td>{{ $admin->email ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Phone Number:</td>
                <td>{{ $admin->phone_number ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Gender:</td>
                <td>{{ $admin->gender ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Attachment:</td>
                <td>
                  @if($admin->fileUpload)
                    @foreach($admin->fileUpload->attachments as $attachment)
                      <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}"><img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100"></a>
                    @endforeach
                  @else
                    -
                  @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ $admin->created_at ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ $admin->updated_at ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
          <a href="{{ route('admin.admin.index') }}" class="btn btn-secondary">Back</a>
          @if(auth()->user()->hasPermission('admin-edit'))
            <a href="{{ route('admin.admin.edit', $admin->id) }}" class="btn btn-warning"><i class="fa-solid fa-pen"></i> Edit</a>
          @endif
        </div>
      </div>
    </div>
  </div>
</div>
@endsection