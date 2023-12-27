@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.faq.index') }}" class="text-muted">FAQ</a></span> / Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.faq.update', $faq->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label" for="">Pertanyaan <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="pertanyaan" value="{{ $faq->pertanyaan }}" placeholder="Pertanyaan">
              @error('pertanyaan')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Jawaban <span class="text-danger">*</span></label>
              <textarea class="form-control" name="jawaban" rows="3" placeholder="jawaban">{{ $faq->jawaban }}</textarea>
              @error('jawaban')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Tag (Optional)</label>
              <select class="form-select select3" name="tags[]" multiple style="width: 100%;">
                @php
                  $tags = explode(',', $faq->tag);
                @endphp
                @foreach ($tags as $tag)
                  <option value="{{ $tag }}" selected>{{ $tag }}</option>
                @endforeach
              </select>
              @error('tags')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.faq.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
