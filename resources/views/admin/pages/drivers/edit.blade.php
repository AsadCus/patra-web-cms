@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.loading-overlay')
@endpush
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
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" value="{{ $driver->user->name }}">
            @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="email" value="{{ $driver->user->email }}">
            @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="phone_number" value="{{ $driver->user->phone_number }}">
            @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
            <select class="form-select" name="gender">
              <option disabled selected>Open this select menu</option>
              <option value="men" @if($driver->user->gender == 'men')@selected(true)@endif>Men</option>
              <option value="women" @if($driver->user->gender == 'women')@selected(true)@endif>Women</option>
            </select>
            @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Password</label>
          <input type="text" class="form-control" name="password">
          @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Attachment</label>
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
      { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path . '/' . $attachment->file_hash) }}', },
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
@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.loading-overlay')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Operator /</span> Edit</h4>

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
      <form action="{{ route('admin.operator.update', $operator->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="row">
          <div class="mb-3 col-md-4">
            <label class="form-label" for="">Name <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="name" value="{{ $operator->name }}">
            @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-4">
            <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
            <input type="number" class="form-control" name="phone_number" value="{{ $operator->phone_number }}">
            @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-4">
            <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
            <select class="form-select" name="gender">
              <option disabled selected>Open this select menu</option>
              <option value="men" @if($operator->gender == 'men')@selected(true)@endif>Men</option>
              <option value="women" @if($operator->gender == 'women')@selected(true)@endif>Women</option>
            </select>
            @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="row">
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Email <span class="text-danger">*</span></label>
            <input type="email" class="form-control" name="email" value="{{ $operator->email }}">
            @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 col-md-6">
            <label class="form-label" for="">Password</label>
            <input type="text" class="form-control" name="password">
            @error('password')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Attachment</label>
          <div class="drag-drop-image-uploader mb-3"></div>
          @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <a href="{{ route('admin.operator.index') }}" class="btn btn-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">Submit</button>
      </form>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script type="text/javascript">
  @if ($operator && $operator->fileUpload && $operator->fileUpload->attachments)
    let preloaded = [
      @foreach($admin->fileUpload->attachments as $attachment)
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