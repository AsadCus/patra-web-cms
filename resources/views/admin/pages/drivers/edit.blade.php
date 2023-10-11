@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.loading-overlay')
  @include('admin.templates.plugins.select2')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Driver /</span> Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.driver.update', $driver->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label" for="">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" value="{{ $driver->name }}">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Phone Number (Optional)</label>
              <input type="number" class="form-control" name="phone_number" value="{{ $driver->phone_number }}">
              @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Gender (Optional)</label>
              <select class="form-select select" name="gender">
                <option disabled selected>Open this select menu</option>
                <option value="men" @if($driver->gender == 'men')@selected(true)@endif>Men</option>
                <option value="women" @if($driver->gender == 'women')@selected(true)@endif>Women</option>
              </select>
              @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" value="{{ $driver->email }}">
              @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Password</label>
              <input type="text" class="form-control" name="password">
              @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Attachment (Optional)</label>
              <div class="drag-drop-image-uploader mb-3"></div>
              @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.driver.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script type="text/javascript">
  @if ($driver && $driver->fileUpload && $driver->fileUpload->attachments)
    let preloaded = [
      @foreach($driver->fileUpload->attachments as $attachment)
        { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path . '/' . $attachment->file_hash) }}' },
      @endforeach
    ];
  @else
    let preloaded = [];
  @endif

  $(document).ready(function(){
    $('.drag-drop-image-uploader').imageUploader({
      preloaded: preloaded,
      imagesInputName: 'attachment',
      maxFiles: 1,
    });
  });
</script>
@endpush