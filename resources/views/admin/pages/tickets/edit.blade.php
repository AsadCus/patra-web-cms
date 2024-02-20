@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.ticket.index') }}" class="text-muted">Ticket</a></span> / @if($ticket->status == 3) Draft @else Edit @endif</h4>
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
            <h5 class="mb-0">Customer</h5>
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
                  <option value="{{ $vehicle->id }}"
                    @if($ticket->detailTicket->number_plate == $vehicle->id) selected @endif>
                    {{ $vehicle->number_plate }}
                  </option>
                @endforeach

                @if(!$vehicles->contains('id', $ticket->detailTicket->number_plate))
                  <option value="{{ $ticket->detailTicket->number_plate }}" selected>
                    {{ $ticket->detailTicket->number_plate }}
                  </option>
                @endif
              </select>
              @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputDriverCodeContainer" style="display: none;">
              <label class="form-label" for="">Driver Code / Name <span class="text-danger">*</span></label>
              <select class="form-select select3 required" name="driver_code" id="driver_code" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                  @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}"
                      @if($ticket->detailTicket->driver_code == $driver->id) selected @endif>
                      {{ $driver->driver_code }}
                    </option>
                  @endforeach

                  @if(!$drivers->contains('id', $ticket->detailTicket->driver_code))
                    <option value="{{ $ticket->detailTicket->driver_code }}" selected>
                      {{ $ticket->detailTicket->driver_code }}
                    </option>
                  @endif
              </select>
              @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputRangeTimeContainer" style="display: none;">
              <label class="form-label" for="">Rentang Waktu Pengerjaan (Day)</label>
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
              <div class="form-check mb-2" id="newMapCheckContainer">
                <input class="form-check-input" type="checkbox" name="new_map" id="newMap">
                <label class="form-check-label">
                  New Map Location
                </label>
              </div>
              <div id="newMapContainer2">
                  <div id="map2" style="height: 400px; width: 100%;" class="mb-2"></div>
              </div>
              <div id="newMapContainer" style="display: none;">
                <input type="hidden" readonly class="form-control mb-3" name="location" id="location" value="{{ $ticket->detailTicket->location }}">
                <input type="hidden" readonly class="form-control mb-3" name="lat" id="lat" value="{{ $ticket->detailTicket->lat }}">
                <input type="hidden" readonly class="form-control" name="long" id="long" value="{{ $ticket->detailTicket->long }}">
                <div class="row g-3">
                  <div class="mb-3 col-md-6">
                    <label class="form-label" for="">Provinsi (Optional)</label>
                    <select class="form-select select2" id="province" name="province" style="width: 100%;">
                      <option disabled selected value="">Open this select menu</option>
                      @foreach ($provinces as $province)
                        <option value="{{ $province->prov_id }}">{{ $province->prov_name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="mb-3 col-md-6">
                    <label class="form-label" for="">Kabupaten/Kota (Optional)</label>
                    <select class="form-select select2" id="city" name="city" style="width: 100%;">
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

                <div id="map" class="mb-3" style="height: 400px; width: 100%;" class="mb-2"></div>
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Location Details (Optional)</label>
                <textarea class="form-control" name="location_details" id="location_details" rows="3">{{ $ticket->detailTicket->location_details }}</textarea>
                @error('location_details')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="mb-3" id="inputFileContainer" style="display: none;">
              <label class="form-label" for="">File <span class="text-danger">*</span></label>
              @if($ticket->detailTicket->fileUpload)
                @foreach($ticket->detailTicket->fileUpload->attachments->where('status', 1) as $attachment)
                  <div class="mb-1">
                    <div class="d-flex gap-1 mb-1">
                      <input type="file" class="form-control" name="attachment[]" value="{{ $attachment->file_name }}" placeholder="File">
                      <a href="{{ route('admin.ticket.delete-file', $attachment->id) }}" class="btn btn-icon btn-danger deleteImage"><i class="fa fa-minus"></i></a>
                    </div>
                    @if (in_array(pathinfo($attachment->file_name, PATHINFO_EXTENSION), ['png', 'jpg', 'jpeg', 'gif']))
                      <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100px" height="100px" alt="">
                    @else
                      <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" target="_blank">{{ $attachment->file_name }}</a>
                    @endif
                  </div>
                @endforeach
              @endif
              <div id="inputMultipleFileContainer"></div>
              <button type="button" class="btn btn-icon btn-primary" onclick="addInput()"><i class="fa fa-plus"></i></button>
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
  $(document).ready(function() {
    $('#newMap').change(function() {
      if ($(this).is(':checked')) {
        $('#newMapContainer').show();
        $('#newMapContainer2').hide();
      } else {
        $('#newMapContainer').hide();
        $('#newMapContainer2').show();
      }
    });

    $('#newMapContainer').hide();
    $('#newMapContainer2').show();
  });

  function initMap() {
  let myLatlng;
  const map1 = new google.maps.Map(document.getElementById("map"), {
    zoom: 15,
    center: myLatlng,
  });

  let requestQuery = subdistrictName + ', ' + districtName + ', ' + cityName + ', ' + provinceName;
  let request = {
    query: requestQuery,
    fields: ["name", "geometry"],
  };

  const service1 = new google.maps.places.PlacesService(map1);
  service1.findPlaceFromQuery(request, (results, status) => {
    console.log(results);
    if (status === google.maps.places.PlacesServiceStatus.OK && results) {
      map1.setCenter(results[0].geometry.location);
    }
  });

  let infoWindow1 = new google.maps.InfoWindow({
    content: "",
    position: myLatlng,
  });

  infoWindow1.open(map1);
  map1.addListener("click", (mapsMouseEvent) => {
    infoWindow1.close();
    infoWindow1 = new google.maps.InfoWindow({
      position: mapsMouseEvent.latLng,
      disableAutoPan: true,
    });
    infoWindow1.setContent(
      JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2),
    );
    infoWindow1.open(map1);

    const locationInput = document.querySelector('input[name="location"]');
    locationInput.value = subdistrictName + ', ' + districtName + ', ' + cityName + ', ' + provinceName;
    const latInput = document.querySelector('input[name="lat"]');
    latInput.value = mapsMouseEvent.latLng.lat();
    const longInput = document.querySelector('input[name="long"]');
    longInput.value = mapsMouseEvent.latLng.lng();
  });
}

window.initMap = initMap;

// Second initMap function
function initMap2() {
  var latitude = {{ $ticket->detailTicket->lat }};
  var longitude = {{ $ticket->detailTicket->long }};

  // Check if latitude and longitude have valid values
  if (!isNaN(latitude) && !isNaN(longitude)) {
    var myLatLng = {lat: latitude, lng: longitude};

    var map2 = new google.maps.Map(document.getElementById('map2'), {
      center: myLatLng,
      zoom: 14
    });

    var marker = new google.maps.Marker({
      position: myLatLng,
      map: map2,
      title: latitude + ', ' + longitude
    });
  }
}

// Call both initMap functions on page load
window.onload = function() {
  initMap();
  initMap2();
};
</script>
<script type="text/javascript">
    let preloaded = [
      @if($ticket->detailTicket->file_upload_id == null)
      @else
        @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
          { id: {{ $attachment->id }}, src: '{{ asset($attachment->file_path . '/' . $attachment->file_hash) }}', },
        @endforeach
      @endif
    ];

  $(document).ready(function(){
    $('.drag-drop-image-uploader').imageUploader({
      preloaded: preloaded,
      imagesInputName: 'attachment',
    });
  });

  function addInput() {
      var container = document.getElementById('inputMultipleFileContainer');
      var fileInputTemplate = `
          <div class="mb-1">
              <div class="d-flex gap-1 mb-1">
                  <input type="file" class="form-control" name="attachment[]" onchange="previewFile(this)" />
                  <button type="button" class="btn btn-icon btn-danger" onclick="removeInput(this)"><i class="fa fa-minus"></i></button>
              </div>
              <div class="filePreview" style="display: none;"></div>
          </div>
      `;
      var template = document.createElement('template');
      template.innerHTML = fileInputTemplate.trim();
      container.appendChild(template.content.firstChild);
  }

  function removeInput(element) {
      var container = document.getElementById('inputMultipleFileContainer');
      container.removeChild(element.parentNode.parentNode);
  }

  function previewFile(input) {
      var previewContainer = input.parentNode.parentNode.querySelector('.filePreview');
      var file = input.files[0];

      if (file) {
          var reader = new FileReader();

          reader.onload = function (e) {
              if (file.type.match('image.*')) {
                  var img = document.createElement('img');
                  img.src = e.target.result;
                  img.width = 100;
                  img.height = 100;
                  previewContainer.innerHTML = '';
                  previewContainer.appendChild(img);
              } else {
                  var link = document.createElement('a');
                  link.href = e.target.result;
                  link.target = '_blank';
                  link.innerText = file.name;
                  previewContainer.innerHTML = '';
                  previewContainer.appendChild(link);
              }

              previewContainer.style.display = 'block';
          };

          reader.readAsDataURL(file);
      }
  }
</script>
<script>
  $(document).ready(function () {
    $('#category').change(function () {
      category();
    });

    category();

    function category(){
      var categoryId = $('#category').val();
      var inputLocation = $('#category').find(':selected').data('input-location');
      var inputFile = $('#category').find(':selected').data('input-file');
      var inputNumberPlate = $('#category').find(':selected').data('input-number-plate');
      var inputDriverCode = $('#category').find(':selected').data('input-driver-code');
      var inputRangeTime = $('#category').find(':selected').data('input-range-time');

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
                        var isSelected = value.id == '{{ $ticket->subcategory_id }}' ? 'selected' : '';
                        $('#subcategory').append('<option value="' + value.id + '" ' + 'data-input-location="' + value.input_location + '" ' + 'data-input-file="' + value.input_file + '" ' + 'data-input-number-plate="' + value.input_number_plate + '" ' + 'data-input-driver-code="' + value.input_driver_code + '" ' + 'data-input-range-time="' + value.range_time + '" ' + isSelected + '>' + value.name + '</option>');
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
          } else {
              $('#inputLocationContainer').hide();
              $('#inputLocationContainer input, #inputLocationContainer select, #inputLocationContainer textarea').val('');
              $('#newMapContainer2').hide();
              $('#newMapCheckContainer').hide();
              $('#newMapContainer').show();
              $('#inputLocationContainer select').prop('selectedIndex', 0);
          }

          if (inputFile == 1) {
              $('#inputFileContainer').show();
              $(document).find('.drag-drop-image-uploader').html('')
              $('.drag-drop-image-uploader').imageUploader({
                preloaded: preloaded,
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
              $('#inputNumberPlateContainer input, #inputNumberPlateContainer #number_plate, #inputNumberPlateContainer textarea').val('');
              $('#inputNumberPlateContainer #number_plate').html('<option disabled selected value="">Open this select menu</option>');
          }

          if (inputDriverCode == 1) {
              $('#inputDriverCodeContainer').show();
              $('#inputDriverCodeContainer input, #inputDriverCodeContainer select, #inputDriverCodeContainer textarea').prop('required', true);
            } else {
              $('#inputDriverCodeContainer').hide();
              $('#inputDriverCodeContainer input, #inputDriverCodeContainer #driver_code, #inputDriverCodeContainer textarea').val('');
              $('#inputDriverCodeContainer #driver_code').html('<option disabled selected value="">Open this select menu</option>');
          }

          if (inputRangeTime) {
              $('#inputRangeTimeContainer').show();
              $('#inputRangeTimeContainer #rangetime').val(inputRangeTime);
              $('#inputRangeTimeContainer input, #inputRangeTimeContainer select, #inputRangeTimeContainer textarea').prop('required', true);
            } else {
              $('#inputRangeTimeContainer').hide();
              $('#inputRangeTimeContainer input, #inputRangeTimeContainer select, #inputRangeTimeContainer textarea').val('');
          }
      }

      function hideInputContainers() {
          $('#inputLocationContainer').hide();
          $('#inputFileContainer').hide();
          $('#inputNumberPlateContainer').hide();
          $('#inputDriverCodeContainer').hide();
          $('#inputRangeTimeContainer').hide();
      }
    }
  });
</script>
<script type="text/javascript">
    let provinceName, cityName, districtName, subdistrictName
    $(document).ready(function () {

      $('#province').on('change', function () {
          var provinceId = $(this).val();
          provinceName = $(this).children("option:selected").text();
          console.log(provinceName)
          if (provinceId) {
              $.ajax({
                  url: '/admin/get-cities',
                  type: 'GET',
                  data: { province_id: provinceId },
                  success: function (data) {
                      $('#city').empty();
                      $('#city').append('<option disabled selected value="">Open this select menu</option>');
                      $.each(data, function (key, value) {
                          $('#city').append('<option value="' + value.city_id + '">' + value.city_name + '</option>');
                      });
                  }
              });
              initMap();
          } else {
              $('#city').empty();
              $('#district').empty();
          }
      });

      $('#city').on('change', function () {
          var cityId = $(this).val();
          cityName = $(this).children("option:selected").text();
          console.log(cityName)
          if (cityId) {
              $.ajax({
                  url: '/admin/get-districts',
                  type: 'GET',
                  data: { city_id: cityId },
                  success: function (data) {
                      $('#district').empty();
                      $('#district').append('<option disabled selected value="">Open this select menu</option>');
                      $.each(data, function (key, value) {
                          $('#district').append('<option value="' + value.dis_id + '">' + value.dis_name + '</option>');
                      });
                  }
              });
              initMap();
          } else {
              $('#district').empty();
          }
      });

      $('#district').on('change', function () {
          var districtId = $(this).val();
          districtName = $(this).children("option:selected").text();
          console.log(districtName)
          if (districtId) {
              $.ajax({
                  url: '/admin/get-subdistricts',
                  type: 'GET',
                  data: { district_id: districtId },
                  success: function (data) {
                      $('#subdistrict').empty();
                      $('#subdistrict').append('<option disabled selected value="">Open this select menu</option>');
                      $.each(data, function (key, value) {
                          $('#subdistrict').append('<option value="' + value.subdis_id + '">' + value.subdis_name + '</option>');
                      });
                  }
              });
              initMap();
          } else {
              $('#subdistrict').empty();
              $('#district').empty();
          }
      });

      $('#subdistrict').on('change', function () {
          var subdistrictId = $(this).val();
          subdistrictName = $(this).children("option:selected").text();
          console.log(subdistrictName);
          initMap();
      });
    });
  </script>

















<script>
  document.addEventListener('DOMContentLoaded', function () {
    var driverId = "{{ $ticket->pemohon->driver_id }}";
    var showDriverCodeCheckbox = document.getElementById('showDriverCode');
    var driverCodeDiv = document.getElementById('driverCode');
    var driverSelect = document.querySelector('select[name="driver_id"]');

    // Check if driverId is not null or empty
    if (driverId !== null && driverId !== "") {
      showDriverCodeCheckbox.checked = true;
    }

    showDriverCodeCheckbox.addEventListener('change', function () {
      if (showDriverCodeCheckbox.checked) {
        driverCodeDiv.style.display = 'block';
      } else {
        driverCodeDiv.style.display = 'none';
        // Set the value of the driver select to null when the checkbox is unchecked
        driverSelect.value = '';
      }
    });

    // Initialize the display based on the initial checkbox state
    driverCodeDiv.style.display = showDriverCodeCheckbox.checked ? 'block' : 'none';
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
