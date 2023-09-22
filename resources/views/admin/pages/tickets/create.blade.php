@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Create</h4>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <form action="{{ route('admin.ticket.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="card mb-3">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Pemohon</h5>
      </div>
      <div class="card-body">
        <div class="mb-3">
          <label class="form-label" for="">Email <span class="text-danger">*</span></label>
          <input type="email" class="form-control" name="email" id="email">
          @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Name <span class="text-danger">*</span></label>
          <input type="text" class="form-control" name="name" id="name">
          @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
          <input type="number" class="form-control" name="phone_number" id="phoneNumber">
          @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
          <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
          <select class="form-select" name="gender" id="gender">
            <option disabled selected>Open this select menu</option>
            <option value="men">Men</option>
            <option value="women">Women</option>
          </select>
          @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
        </div>
      </div>
    </div>

    <div class="card">
      <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Ticket</h5>
      </div>
      <div class="card-body">
          <div class="mb-3">
            <label class="form-label" for="">Category <span class="text-danger">*</span></label>
            <select class="form-select category" name="category_id">
              <option disabled selected>Open this select menu</option>
              @foreach($categories as $category)
                <option
                value="{{ $category->id }}"
                data-input-file="{{ $category->input_file }}" 
                data-input-location="{{ $category->input_location }}" 
                data-input-number-plate="{{ $category->input_number_plate }}"
                data-input-driver-code="{{ $category->input_driver_code }}"
                >{{ $category->name }}</option>
              @endforeach
            </select>
            @error('category_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="">Priority <span class="text-danger">*</span></label>
            <select class="form-select" name="priority_id">
              <option disabled selected>Open this select menu</option>
              @foreach($priorities as $priority)
                <option value="{{ $priority->id }}">{{ $priority->name }}</option>
              @endforeach
            </select>
            @error('priority_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="">Target Time <span class="text-danger">*</span></label>
            <input type="datetime-local" class="form-control" name="range_time">
            @error('range_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="">Subject <span class="text-danger">*</span></label>
            <input type="text" class="form-control" name="subject">
            @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3">
            <label class="form-label" for="">Content <span class="text-danger">*</span></label>
            <textarea class="form-control" name="content" rows="3"></textarea>
            @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="row g-2 mb-3 input-location" style="display: none;">
            <input type="hidden" class="form-control" name="location">
            <div class="col-md-3">
              <label class="form-label" for="">Provinsi <span class="text-danger">*</span></label>
              <select class="form-select" id="province" name="province">
                <option disabled selected>Open this select menu</option>
                @foreach ($provinces as $province)
                  <option value="{{ $province->prov_id }}">{{ $province->prov_name }}</option>
                @endforeach
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="">Kabupaten/Kota <span class="text-danger">*</span></label>
              <select class="form-select" id="city" name="city">
                <option disabled selected value="">Open this select menu</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="">Kecamatan <span class="text-danger">*</span></label>
              <select class="form-select" id="district" name="district">
                <option disabled selected value="">Open this select menu</option>
              </select>
            </div>
            <div class="col-md-3">
              <label class="form-label" for="">Kelurahan <span class="text-danger">*</span></label>
              <select class="form-select" id="subdistrict" name="subdistrict">
                <option disabled selected value="">Open this select menu</option>
              </select>
            </div>
            <div id="map" style="height: 400px; width: 100%;"></div>
          </div>
          <div class="mb-3 input-file" style="display: none;">
            <label class="form-label" for="">Attachment <span class="text-danger">*</span></label>
            <div class="drag-drop-image-uploader"></div>
            @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 input-number-plate" style="display: none;">
            <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
            <select class="form-select" name="number_plate">
              <option disabled selected>Open this select menu</option>
              @foreach($vehicles as $vehicle)
                <option value="{{ $vehicle->number_plate }}">{{ $vehicle->number_plate }}</option>
              @endforeach
            </select>
            @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <div class="mb-3 input-driver-code" style="display: none;">
            <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
            <select class="form-select" name="driver_code">
              <option disabled selected>Open this select menu</option>
              @foreach($drivers as $driver)
                <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
              @endforeach
            </select>
            @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
          </div>
          <a href="{{ route('admin.category.index') }}" class="btn btn-secondary">Cancel</a>
          <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </div>
  </form>
</div>
@endsection
@push('scripts')
<script>
  $('.category').on('change', function() {
    var selectedOption = $(this).find('option:selected');
    
    if (selectedOption.data('input-location') === 1) {
      $('.input-location').show();
    } else {
      $('.input-location').hide();
      $('.input-location input').val('');
    }

    if (selectedOption.data('input-file') === 1) {
      $('.input-file').show();
      $('.drag-drop-image-uploader').imageUploader({
        imagesInputName: 'attachment',
      });
    } else {
      $('.input-file').hide();
      $('.input-file .drag-drop-image-uploader').empty();
    }

    if (selectedOption.data('input-number-plate') === 1) {
      $('.input-number-plate').show();
    } else {
      $('.input-number-plate').hide();
      $('.input-number-plate select').val('');
    }

    if (selectedOption.data('input-driver-code') === 1) {
      $('.input-driver-code').show();
    } else {
      $('.input-driver-code').hide();
      $('.input-driver-code select').val('');
    }
  });
</script>
<script>
  $(document).ready(function () {
    $("#email").autocomplete({
        source: function (request, response) {
            $.get('/admin/get-user-emails', { term: request.term }, function (data) {
                response(data);
            });
        },
        minLength: 2,
        select: function (event, ui) {
            var selectedEmail = ui.item.value;
            $.get('/admin/get-user-by-email', { email: selectedEmail }, function (data) {
                if (data) {
                    $('#name').val(data.name);
                    $('#phoneNumber').val(data.phone_number);
                    $('#gender').val(data.gender);
                }
            });
        }
    });
  });
</script>
@endpush