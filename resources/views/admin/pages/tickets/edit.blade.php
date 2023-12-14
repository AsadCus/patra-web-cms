@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.ticket.index') }}" class="text-muted">Ticket</a></span> / Edit</h4>
  </div>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <form action="{{ route('admin.ticket.update', $ticket->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Caller</h5>
            <div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="showDriverCode" {{ $ticket->pemohon->driver_id ? 'checked' : '' }}>
                <label class="form-check-label">
                  Driver Code
                </label>
              </div>
            </div>
          </div>
          <div class="card-body">
            <div class="mb-3" id="driverCode">
              <label class="form-label" for="">Driver Code (Optional)</label>
              <select class="form-select select3" name="driver_id" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @if($ticket->pemohon->driver_id)
                  <option value="{{ $ticket->pemohon->driver_id }}" selected>{{ $ticket->pemohon->driver_id }}</option>
                @endif
                @foreach($drivers as $driver)
                  <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
                @endforeach
              </select>
              @error('driver_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ---------------------------------- name ---------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Name (Optional)</label>
              <input type="text" class="form-control" name="name" id="name" placeholder="Name" value="{{ $ticket->pemohon->name }}">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------------ phone number ------------------------------ */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="phone_number" id="phoneNumber" value="{{ $ticket->pemohon->phone_number }}" placeholder="Phone Number" @if(request()->input('ticket_type') == 'call') readonly value="{{ request()->input('phone_number') }}" @endif required>
              @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ---------------------------------- email --------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" id="email" placeholder="Email" value="{{ $ticket->pemohon->email }}">
              @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* --------------------------------- gender --------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Gender (Optional)</label>
              <select class="form-select" name="gender" id="gender">
                <option disabled selected value="">Open this select menu</option>
                <option value="men" @if($ticket->pemohon->gender == 'men')@selected(true)@endif>Men</option>
                <option value="women" @if($ticket->pemohon->gender == 'women')@selected(true)@endif>Women</option>
              </select>
              @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div>
      {{-- <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Caller</h5>
          </div>
          <div class="card-body">
            <div class="mb-3">
              <label class="form-label" for="">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" id="email" value="{{ $ticket->pemohon->email }}">
              @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Name <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="name" id="name" value="{{ $ticket->pemohon->name }}">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="phone_number" id="phoneNumber" value="{{ $ticket->pemohon->phone_number }}">
              @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
              <select class="form-select" name="gender" id="gender">
                <option disabled selected>Open this select menu</option>
                <option value="men" @if($ticket->pemohon->gender == 'men')@selected(true)@endif>Men</option>
                <option value="women" @if($ticket->pemohon->gender == 'women')@selected(true)@endif>Women</option>
              </select>
              @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
          </div>
        </div>
      </div> --}}
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ticket</h5>
          </div>
          <div class="card-body">
            <input type="hidden" class="form-control" name="user_id" id="user_id" value="{{ auth()->user()->id }}">
            @if(request()->input('ticket_type') == 'omni')
              <input type="hidden" class="form-control" name="ticket_type" value="omni">
              <div class="mb-3">
                <label class="form-label" for="">Source (Channel) <span class="text-danger">*</span></label>
                <select class="form-select select3" name="source_id" id="source_id" @if(request()->input('ticket_type') == 'omni') required @endif>
                  <option disabled selected value="">Open this select menu</option>
                  @foreach ($sources as $source)
                    <option value="{{ $source->id }}">{{ $source->name }}</option>
                  @endforeach
                </select>
                @error('source_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            @elseif(request()->input('ticket_type') == 'call')
              <input type="hidden" class="form-control" name="ticket_type" value="call">
            @else
              <input type="hidden" class="form-control" name="ticket_type" value="ticket">
            @endif

            <div class="mb-3">
              <label class="form-label" for="">Category <span class="text-danger">*</span></label>
              <select class="form-select select2" name="category_id" id="category" style="width: 100%" required>
                <option disabled selected value="">Open this select menu</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" data-input-location="{{ $category->input_location }}" data-input-file="{{ $category->input_file }}" data-input-number-plate="{{ $category->input_number_plate }}" data-input-driver-code="{{ $category->input_driver_code }}" data-input-range-time="{{ $category->range_time }}" @if($ticket->category_id == $category->id)@selected(true) @endif>{{ $category->name }}</option>
                @endforeach
              </select>
              @error('category_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="subcategoryContainer" style="display: none;">
              <label class="form-label" for="">Subcategory (Optional)</label>
              <select class="form-select select2" name="subcategory_id" id="subcategory" style="width: 100%"></select>
              @error('subcategory_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputNumberPlateContainer" style="display: none;">
              <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
              <select class="form-select select3 required" name="number_plate" id="number_plate" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($vehicles as $vehicle)
                  <option value="{{ $vehicle->number_plate }}">{{ $vehicle->number_plate }}</option>
                @endforeach
              </select>
              @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputDriverCodeContainer" style="display: none;">
              <label class="form-label" for="">Driver Code / Name <span class="text-danger">*</span></label>
              <select class="form-select select3 required" name="driver_code" id="driver_code" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($drivers as $driver)
                  <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
                @endforeach
              </select>
              @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputRangeTimeContainer" style="display: none;">
              <label class="form-label" for="">Range Time (Hour)</label>
              <input readonly type="number" class="form-control" name="range_time" id="rangetime">
              @error('range_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label" for="">Subject <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" value="{{ $ticket->detailTicket->subject }}" required>
              @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label" for="">Content <span class="text-danger">*</span></label>
              <textarea class="form-control" name="content" id="content" rows="3" placeholder="Content" required>{{ $ticket->detailTicket->content }}</textarea>
              @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputLocationContainer" style="display: none;">
              <input type="hidden" class="form-control" name="location" id="location">
              <input type="hidden" class="form-control" name="lat" id="lat">
              <input type="hidden" class="form-control" name="long" id="long">
              <div class="row g-3">
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Provinsi <span class="text-danger">*</span></label>
                  <select class="form-select select2 required" id="province" name="province" style="width: 100%;">
                    <option disabled selected value="">Open this select menu</option>
                    @foreach ($provinces as $province)
                      <option value="{{ $province->prov_id }}">{{ $province->prov_name }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Kabupaten/Kota <span class="text-danger">*</span></label>
                  <select class="form-select select2 required" id="city" name="city" style="width: 100%;">
                    <option disabled selected value="">Open this select menu</option>
                  </select>
                </div>
              </div>
              <div class="row g-3">
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Kecamatan (Optional)</label>
                  <select class="form-select select2" id="district" name="district" style="width: 100%;">
                    <option disabled selected value="">Open this select menu</option>
                  </select>
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Kelurahan (Optional)</label>
                  <select class="form-select select2" id="subdistrict" name="subdistrict" style="width: 100%;">
                    <option disabled selected value="">Open this select menu</option>
                  </select>
                </div>
              </div>

              <div id="map" class="mb-3" style="height: 400px; width: 100%;"></div>

              <div class="mb-3">
                <label class="form-label" for="">Location Details (Optional)</label>
                <textarea class="form-control" name="location_details" id="location_details" rows="3"></textarea>
                @error('location_details')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="mb-3" id="inputFileContainer" style="display: none;">
              <label class="form-label" for="">Attachment (Optional)</label>
              <div class="drag-drop-image-uploader"></div>
              @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" id="submitButton">Submit</button>
          </div>
        </div>
        {{-- <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit</h5>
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
                  @if($ticket->category_id == $category->id)@selected(true)@endif
                  >{{ $category->name }}</option>
                @endforeach
              </select>
              @error('category_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Subject <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="subject" value="{{ $ticket->detailTicket->subject }}">
              @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Content <span class="text-danger">*</span></label>
              <textarea class="form-control" name="content" rows="3">{{ $ticket->detailTicket->content }}</textarea>
              @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3 input-location" style="display: none;">
              <label class="form-label" for="">Location <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="location" value="{{ $ticket->detailTicket->location }}">
              @error('location')<div class="form-text text-danger">{{ $message }}</div>@enderror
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
                  <option value="{{ $vehicle->number_plate }}" @if($ticket->detailTicket->number_plate == $vehicle->number_plate)@selected(true)@endif>{{ $vehicle->number_plate }}</option>
                @endforeach
              </select>
              @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3 input-driver-code" style="display: none;">
              <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
              <select class="form-select" name="driver_code">
                <option disabled selected>Open this select menu</option>
                @foreach($drivers as $driver)
                  <option value="{{ $driver->driver_code }}" @if($ticket->detailTicket->driver_code == $driver->driver_code)@selected(true)@endif>{{ $driver->driver_code }}</option>
                @endforeach
              </select>
              @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </div> --}}
      </div>
    </div>
  </form>
</div>
@endsection
@push('scripts')
<script>
  $(document).ready(function () {
    $('#category').change(function () {
      var categoryId = $(this).val();
      var inputLocation = $(this).find(':selected').data('input-location');
      var inputFile = $(this).find(':selected').data('input-file');
      var inputNumberPlate = $(this).find(':selected').data('input-number-plate');
      var inputDriverCode = $(this).find(':selected').data('input-driver-code');
      var inputRangeTime = $(this).find(':selected').data('input-range-time');

      let deadline = addDate(parseInt(inputRangeTime));
      $('#rangetime').val(inputRangeTime);
      $("#placeDeadline").html(deadline);

      $('#subcategory').empty();
      $('#subcategoryContainer').hide();
      $('#inputLocationContainer').hide();
      $('#inputFileContainer').hide();
      $('#inputNumberPlateContainer').hide();
      $('#inputDriverCodeContainer').hide();
      $('#inputRangeTimeContainer').hide();

      if (categoryId) {
          $.ajax({
              url: "{{ route('admin.get-subcategories', ':categoryId') }}".replace(':categoryId', categoryId),
              type: 'GET',
              success: function (data) {
                if (data.length > 0) {
                    $('#subcategory').append('<option value="" selected>Open this select menu</option>');
                    $.each(data, function (key, value) {
                      $('#subcategory').append('<option value="' + value.id + '" ' + 'data-input-location="' + value.input_location + '" ' + 'data-input-file="' + value.input_file + '" ' + 'data-input-number-plate="' + value.input_number_plate + '" ' + 'data-input-driver-code="' + value.input_driver_code + '" ' + 'data-input-range-time="' + value.range_time + '">' + value.name + '</option>');
                    });
                    $('#subcategoryContainer').show();

                    showInputContainers();
                } else {
                  showInputContainers(
                    inputLocation,
                    inputFile,
                    inputNumberPlate,
                    inputDriverCode,
                    inputRangeTime
                  );
                }
              }
          });
      } else {
          hideInputContainers();
      }

      $('#subcategory').change(function () {
          var inputLocation = $('#subcategory').find(':selected').data('input-location');
          var inputFile = $('#subcategory').find(':selected').data('input-file');
          var inputNumberPlate = $('#subcategory').find(':selected').data('input-number-plate');
          var inputDriverCode = $('#subcategory').find(':selected').data('input-driver-code');
          var inputRangeTime = $('#subcategory').find(':selected').data('input-range-time');

          let deadline = addDate(parseInt(inputRangeTime));
          $('#rangetime').val(inputRangeTime);
          $("#placeDeadline").html(deadline);

          showInputContainers();
      });

      function showInputContainers() {
        var inputLocation = $('#subcategory').find(':selected').attr('data-input-location') !== undefined ?
            $('#subcategory').find(':selected').attr('data-input-location') :
            $('#category').find(':selected').attr('data-input-location');

        var inputFile = $('#subcategory').find(':selected').attr('data-input-file') !== undefined ?
            $('#subcategory').find(':selected').attr('data-input-file') :
            $('#category').find(':selected').attr('data-input-file');

        var inputNumberPlate = $('#subcategory').find(':selected').attr('data-input-number-plate') !== undefined ?
            $('#subcategory').find(':selected').attr('data-input-number-plate') :
            $('#category').find(':selected').attr('data-input-number-plate');

        var inputDriverCode = $('#subcategory').find(':selected').attr('data-input-driver-code') !== undefined ?
            $('#subcategory').find(':selected').attr('data-input-driver-code') :
            $('#category').find(':selected').attr('data-input-driver-code');

        var inputRangeTime = $('#subcategory').find(':selected').attr('data-input-range-time') !== undefined ?
              $('#subcategory').find(':selected').attr('data-input-range-time') :
              $('#category').find(':selected').attr('data-input-range-time');

        $('#inputLocationContainer input, #inputFileContainer input, #inputNumberPlateContainer input, #inputDriverCodeContainer input, #inputRangeTimeContainer input').prop('required', false);
        $('#inputLocationContainer select, #inputFileContainer select, #inputNumberPlateContainer select, #inputDriverCodeContainer select, #inputRangeTimeContainer select').prop('required', false);
        $('#inputLocationContainer textarea, #inputFileContainer textarea, #inputNumberPlateContainer textarea, #inputDriverCodeContainer textarea, #inputRangeTimeContainer textarea').prop('required', false);

        if (inputLocation == 1) {
            $('#inputLocationContainer').show();
            $('#inputLocationContainer input, #inputLocationContainer #province, #inputLocationContainer #city').prop('required', true);
        } else {
            $('#inputLocationContainer').hide();
        }

        if (inputFile == 1) {
            $('#inputFileContainer').show();
            $(document).find('.drag-drop-image-uploader').html('')
            $('.drag-drop-image-uploader').imageUploader({
              imagesInputName: 'attachment',
            });
        } else {
            $('#inputFileContainer').hide();
            $(document).find('.drag-drop-image-uploader').html('')
        }

        if (inputNumberPlate == 1) {
            $('#inputNumberPlateContainer').show();
            $('#inputNumberPlateContainer input, #inputNumberPlateContainer select, #inputNumberPlateContainer textarea').prop('required', true);
        } else {
            $('#inputNumberPlateContainer').hide();
        }

        if (inputDriverCode == 1) {
            $('#inputDriverCodeContainer').show();
            $('#inputDriverCodeContainer input, #inputDriverCodeContainer select, #inputDriverCodeContainer textarea').prop('required', true);
        } else {
            $('#inputDriverCodeContainer').hide();
        }

        if (inputRangeTime) {
            $('#inputRangeTimeContainer').show();
            $('#inputRangeTimeContainer input, #inputRangeTimeContainer select, #inputRangeTimeContainer textarea').prop('required', true);

            let deadline = addDate(parseInt(inputRangeTime));
            $('#rangetime').val(inputRangeTime);
            $("#placeDeadline").html(deadline);
        } else {
            $('#inputRangeTimeContainer').hide();
        }
      }

      function hideInputContainers() {
          $('#inputLocationContainer').hide();
          $('#inputFileContainer').hide();
          $('#inputNumberPlateContainer').hide();
          $('#inputDriverCodeContainer').hide();
          $('#inputRangeTimeContainer').hide();
      }
    });
  });
</script>


















<script>
  document.addEventListener('DOMContentLoaded', function () {
    var driverId = "{{ $ticket->pemohon->driver_id }}";
    var showDriverCodeCheckbox = document.getElementById('showDriverCode');
    var driverCodeDiv = document.getElementById('driverCode');

    if (driverId !== null && driverId !== "") {
        showDriverCodeCheckbox.checked = true;
    }

    showDriverCodeCheckbox.addEventListener('change', function () {
        driverCodeDiv.style.display = showDriverCodeCheckbox.checked ? 'block' : 'none';
    });

    driverCodeDiv.style.display = showDriverCodeCheckbox.checked ? 'block' : 'none';
  });
</script>

<script type="text/javascript">
  @if($ticket->detailTicket->fileUpload)
    let preloaded = [
      @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
        { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path) }}', },
      @endforeach
    ];
  @endif
</script>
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
      $('.input-file .drag-drop-image-uploader').html('');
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

  $('.category').trigger('change');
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
@push('scripts')
<script type="text/javascript">
  @if($ticket->detailTicket->fileUpload)
    let preloaded = [
      @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
        { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path . '/' . $attachment->file_hash) }}', },
      @endforeach
    ];
  @endif

  $(document).ready(function(){
    $('.drag-drop-image-uploader').imageUploader({
      preloaded: preloaded,
      imagesInputName: 'attachment',
    });
  });
</script>
@endpush
