@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Driver /</span> Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Edit</h5>
    </div>
    <div class="card-body">
      <form action="{{ route('admin.driver.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
          <label class="form-label" for="">Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="name" value="{{ $driver->user->name }}">
          @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" value="{{ $driver->user->email }}">
          @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Password</label>
          <input type="text" class="form-control" name="password">
          @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Attachment <span class="text-danger">*</span></label>
          <div class="drag-drop-image-uploader mb-3"></div>
          @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <a href="{{ route('admin.driver.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script type="text/javascript">
  let preloaded = [
    @foreach($driver->fileUpload->attachments as $attachment)
      { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path) }}', },
    @endforeach
  ];

  $(document).ready(function(){
    $('.drag-drop-image-uploader').imageUploader({
      preloaded: preloaded,
      imagesInputName: 'attachment',
    });
  });
</script>
@endpush