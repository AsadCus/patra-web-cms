@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.loading-overlay')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.source.index') }}" class="text-muted">Source</a></span> / Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.source.update', $source->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label" for="">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" value="{{ $source->name }}" placeholder="Name">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">URL (Optional)</label>
              <input type="text" class="form-control" name="url" value="{{ $source->url }}" placeholder="URL">
              @error('url')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Icon URL <span class="text-danger">*</span></label>
              <select class="form-select select2" name="icon_url">
                <option disabled selected>Open this select menu</option>
                @foreach($iconUrls as $iconUrl)
                  <option value="{{ $iconUrl->id }}" @if($source->icon_url == $iconUrl->id)@selected(true)@endif>{{ $iconUrl->name }}</option>
                @endforeach
              </select>
              @error('icon_url')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Color <span class="text-danger">*</span></label>
              <input class="form-control" type="color" name="color" value="{{ $source->color }}" id="html5-color-input">
              @error('color')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.source.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection