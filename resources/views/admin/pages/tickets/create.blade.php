@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.jquery-ui')
  @include('admin.templates.plugins.loading-overlay')
  @include('admin.templates.plugins.map')
  @include('admin.templates.plugins.quill')
  @include('admin.templates.plugins.select2')
@endpush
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
    <div class="row">
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ticket</h5>
          </div>
          <div class="card-body">
              <div class="mb-3">
                <label class="form-label" for="">Category <span class="text-danger">*</span></label>
                <select class="form-select select2 category" name="category_id">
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
              <div class="mb-3 input-number-plate" style="display: none;">
                <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
                <select class="form-select select2" name="number_plate" style="width: 100%;">
                  <option disabled selected>Open this select menu</option>
                  @foreach($vehicles as $vehicle)
                    <option value="{{ $vehicle->number_plate }}">{{ $vehicle->number_plate }}</option>
                  @endforeach
                </select>
                @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3 input-driver-code" style="display: none;">
                <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
                <select class="form-select select2" name="driver_code" style="width: 100%;">
                  <option disabled selected>Open this select menu</option>
                  @foreach($drivers as $driver)
                    <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
                  @endforeach
                </select>
                @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Subject <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="subject" placeholder="Subject">
                @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Content <span class="text-danger">*</span></label>
                <textarea class="form-control rounded-0 rounded-bottom quill" name="content" rows="3" placeholder="Content"></textarea>
                @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3 input-location" style="display: none;">
                <input type="hidden" class="form-control" name="location">
                <input type="hidden" class="form-control" name="lat">
                <input type="hidden" class="form-control" name="long">
                <div class="row g-3">
                  <div class="mb-3 col-md-6">
                    <label class="form-label" for="">Provinsi <span class="text-danger">*</span></label>
                    <select class="form-select select2" id="province" name="province" style="width: 100%;">
                      <option disabled selected>Open this select menu</option>
                      @foreach ($provinces as $province)
                        <option value="{{ $province->prov_id }}">{{ $province->prov_name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="mb-3 col-md-6">
                    <label class="form-label" for="">Kabupaten/Kota <span class="text-danger">*</span></label>
                    <select class="form-select select2" id="city" name="city" style="width: 100%;">
                      <option disabled selected value="">Open this select menu</option>
                    </select>
                  </div>
                </div>
                <div class="row g-3">
                  <div class="mb-3 col-md-6">
                    <label class="form-label" for="">Kecamatan <span class="text-danger">*</span></label>
                    <select class="form-select select2" id="district" name="district" style="width: 100%;">
                      <option disabled selected value="">Open this select menu</option>
                    </select>
                  </div>
                  <div class="mb-3 col-md-6">
                    <label class="form-label" for="">Kelurahan <span class="text-danger">*</span></label>
                    <select class="form-select select2" id="subdistrict" name="subdistrict" style="width: 100%;">
                      <option disabled selected value="">Open this select menu</option>
                    </select>
                  </div>
                </div>
                <div id="map" class="mb-3" style="height: 400px; width: 100%;"></div>
                <div class="mb-3">
                  <label class="form-label" for="">Location Details (Optional)</label>
                  <textarea class="form-control" name="location_details" rows="3"></textarea>
                  @error('location_details')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="mb-3 input-file" style="display: none;">
                <label class="form-label" for="">Attachment <span class="text-danger">*</span></label>
                <div class="drag-drop-image-uploader"></div>
                @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
              <button type="submit" class="btn btn-primary">Submit</button>
          </div>
        </div>
      </div>
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pemohon</h5>
            {{-- <div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="pemohonSelectEmailOrDriverCode" value="email" checked>
                <label class="form-check-label">Email</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="pemohonSelectEmailOrDriverCode" value="driverCode">
                <label class="form-check-label">Driver Code</label>
              </div>
            </div> --}}
          </div>
          <div class="card-body">
            <div id="pemohonEmail">
              <div class="mb-3">
                <label class="form-label" for="">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="row g-3">
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="phone_number" id="phoneNumber" placeholder="Phone Number">
                  @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
                  <select class="form-select" name="gender" id="gender">
                    <option value="">Open this select menu</option>
                    <option value="men">Men</option>
                    <option value="women">Women</option>
                  </select>
                  @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
            </div>
            {{-- <div id="pemohonDriverCode">
              <div class="mb-3">
                <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
                <select class="form-select" name="driver_id" id="driver_code2">
                  <option value="">Open this select menu</option>
                  @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->driver_code }}</option>
                  @endforeach
                </select>
                @error('driver_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" id="email2" placeholder="Email">
                @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Name <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="name" id="name2" placeholder="Name">
                @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="row g-3">
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
                  <input type="number" class="form-control" name="phone_number" id="phoneNumber2" placeholder="Phone Number">
                  @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Gender <span class="text-danger">*</span></label>
                  <select class="form-select" name="gender" id="gender2">
                    <option value="">Open this select menu</option>
                    <option value="men">Men</option>
                    <option value="women">Women</option>
                  </select>
                  @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
            </div> --}}
          </div>
        </div>
        <div class="sticky-top">
        </div>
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
      $('.input-location textarea').val('');
    }

    if (selectedOption.data('input-file') === 1) {
      $('.input-file').show();
      $(document).find('.drag-drop-image-uploader').html('')
      $('.drag-drop-image-uploader').imageUploader({
        imagesInputName: 'attachment',
      });
    } else {
      $('.input-file').hide();
      $(document).find('.drag-drop-image-uploader').html('')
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
                      $('#city').append('<option value="">Open this select menu</option>');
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
                      $('#district').append('<option value="">Open this select menu</option>');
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
                      $('#subdistrict').append('<option value="">Open this select menu</option>');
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
    
    function initMap() {
      let myLatlng ;
      const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 15,
        center: myLatlng,
      });
      
      let requestQuery = subdistrictName + ', ' + districtName + ', ' + cityName + ', ' + provinceName
      let request = {
        query: requestQuery,
        fields: ["name", "geometry"],
      };
    
      service = new google.maps.places.PlacesService(map);
      service.findPlaceFromQuery(request, (results, status) => {
        console.log(results);
      if (status === google.maps.places.PlacesServiceStatus.OK && results) {
          map.setCenter(results[0].geometry.location);
        }
      });
      let infoWindow = new google.maps.InfoWindow({
        content: "",
        position: myLatlng,
      });
    
      infoWindow.open(map);
      map.addListener("click", (mapsMouseEvent) => {
        infoWindow.close();
        infoWindow = new google.maps.InfoWindow({
          position: mapsMouseEvent.latLng,
          disableAutoPan: true,
        });
        infoWindow.setContent(
          JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2),
        );
        infoWindow.open(map);

        const locationInput = document.querySelector('input[name="location"]');
        locationInput.value = subdistrictName + ', ' + districtName + ', ' + cityName + ', ' + provinceName;
        const latInput = document.querySelector('input[name="lat"]');
        latInput.value = mapsMouseEvent.latLng.lat();
        const longInput = document.querySelector('input[name="long"]');
        longInput.value = mapsMouseEvent.latLng.lng();
      });
    }
    
    window.initMap = initMap;
  </script>

  {{-- /* ---------------------------- get user by email --------------------------- */ --}}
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

    {{-- /* ---------------------------- get user by driver code --------------------------- */ --}}
    <script>
      $('#driver_code2').on('change', function () {
        var selectedDriverCode = $(this).val();

        $.get('/admin/get-user-by-driver-code', { id: selectedDriverCode }, function (data) {
            if (data) {
                $('#name2').val(data.name);
                $('#email2').val(data.email);
                $('#phoneNumber2').val(data.phone_number);
                $('#gender2').val(data.gender);
            }
        });
    });
    </script>

  {{-- /* --------------------------------- pemohon -------------------------------- */ --}}
  <script>
    $(document).ready(function() {
      $("#pemohonDriverCode").hide();
      $("input[name='pemohonSelectEmailOrDriverCode']").change(function() {
        var selectedValue = $(this).val();
        
        if (selectedValue === "email") {
          $("#pemohonEmail").show();
          $("#pemohonDriverCode").hide();
          $("#pemohonDriverCode input").val('');
          $("#pemohonDriverCode select").val('');
        } else if (selectedValue === "driverCode") {
          $("#pemohonDriverCode").show();
          $("#pemohonEmail").hide();
          $("#pemohonEmail input").val('');
          $("#pemohonEmail select").val('');
          $("#pemohonDriverCode #driver_code2").select2();
        }
      });
    });
  </script>
@endpush