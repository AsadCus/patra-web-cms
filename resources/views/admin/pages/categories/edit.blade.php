@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Category /</span> Edit</h4>
  <h4 class="fw-bold py-3 mb-4"><a href="{{ route('admin.category.index') }}" class="text-muted">Category</a></span> / Edit</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card">
        <div class="card-body">
          <form action="{{ route('admin.category.update', $category->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="mb-3">
              <label class="form-label" for="">Category Or Subcategory <span class="text-danger">*</span></label>
              <select class="form-select select2" name="category_or_subcategory" id="categorySelect">
                <option value="category">Category</option>
                <option value="subcategory">Subategory</option>
              </select>
              @error('category_or_subcategory')<div class="form-text text-danger">{{ $message }}</div>@enderror
              @error('ref_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div id="subcategoryDiv">
              <div class="mb-3">
                <label class="form-label" for="">Subategory For <span class="text-danger">*</span></label>
                <select class="form-select select2" name="ref_id">
                  <option disabled selected>Open this select menu</option>
                  @foreach($categories as $category2)
                    <option value="{{ $category2->id }}" @if($category->ref_id == $category2->id)@selected(true)@endif>{{ $category2->name }}</option>
                  @endforeach
                </select>
                @error('ref_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="">Division <span class="text-danger">*</span></label>
                <select class="form-select select2" name="division_id">
                  <option disabled selected>Open this select menu</option>
                  @foreach($divisions as $division)
                    <option value="{{ $division->id }}" @if($category->division_id == $division->id)@selected(true)@endif>{{ $division->name }}</option>
                  @endforeach
                </select>
                @error('division_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            <div class="mb-3">
              <label class="form-label" for="">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" value="{{ $category->name }}" placeholder="Name">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Icon URL <span class="text-danger">*</span></label>
              <select class="form-select select2" name="icon_url">
                <option disabled selected>Open this select menu</option>
                @foreach($iconUrls as $iconUrl)
                  <option value="{{ $iconUrl->id }}" @if($category->icon_url == $iconUrl->id)@selected(true)@endif>{{ $iconUrl->name }}</option>
                @endforeach
              </select>
              @error('icon_url')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Priority <span class="text-danger">*</span></label>
              <select class="form-select select2" name="priority_id">
                <option disabled selected>Open this select menu</option>
                @foreach($priorities as $priority)
                  <option value="{{ $priority->id }}" @if($category->priority_id == $priority->id)@selected(true)@endif>{{ $priority->name }}</option>
                @endforeach
              </select>
              @error('priority_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Rentang Waktu Pengerjaan <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="number" class="form-control" name="range_time" value="{{ $category->range_time }}" placeholder="Target Time">
                <span class="input-group-text">Day</span>
              </div>
              @error('range_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Option</label>
              <div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="input_location" value="1" @if($category->input_location == 1)@checked(true)@endif>
                  <label class="form-check-label">Input Location</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="input_file" value="1" @if($category->input_file == 1)@checked(true)@endif>
                  <label class="form-check-label">Input File</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="input_number_plate" value="1" @if($category->input_number_plate == 1)@checked(true)@endif>
                  <label class="form-check-label">Input Number Plate</label>
                </div>
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="input_driver_code" value="1" @if($category->input_driver_code == 1)@checked(true)@endif>
                  <label class="form-check-label">Input Driver Code</label>
                </div>
              </div>
            </div>
            <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Back</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  $(document).ready(function() {
    $('#subcategoryDiv').hide();

    @if(!is_null($category->ref_id) && !empty($category->ref_id))
      $('#categorySelect').val('subcategory');
      $('#subcategoryDiv').show();
    @endif

    $('#categorySelect').on('change', function() {
      var selectedOption = $(this).val();

      if (selectedOption === 'category') {
        $('select[name="ref_id"]').val(null);
      }

      $('#subcategoryDiv').hide();

      if (selectedOption === 'subcategory') {
        $('#subcategoryDiv').show();
        $('#subcategoryDiv select').select2();
      }
    });
  });
</script>
@endpush
