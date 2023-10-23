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
  <div class="d-flex justify-content-between">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket Call/</span> Create</h4>
    {{-- <h4 id="countdown-timer" class="py-3 mb-4 text-muted fw-light">7</h4> --}}
  </div>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="row mb-3">
    <div class="col-md-4 d-flex justify-content-start align-items-center">
      <div class="demo-inline-spacing">
        <a href="{{ route('admin.call.create') }}" class="btn btn-danger"><i class="fa-solid fa-phone-slash"></i> Accept</a>
        <a href="{{ route('admin.call.create') }}" class="btn btn-warning"><i class="fa-solid fa-phone-volume"></i> Hold</a>
      </div>
    </div>
    <div class="col-md-4 d-flex justify-content-center align-items-center">
      <h4 class="mb-0 fw-bold text-danger">00:00;01</h4>
    </div>
    <div class="col-md-4 d-flex justify-content-end align-items-center">
      <div class="d-flex gap-1 align-items-center">
        <h5 class="mb-0">Status :</h5>
        <div class="btn btn-success">Acctive</div>
      </div>
    </div>
  </div>

  {{-- /* ---------------------------------- form ---------------------------------- */ --}}
  <form id="draftTicket" action="{{ route('admin.ticket.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ticket</h5>
          </div>
          <div class="card-body">
            {{-- /* --------------------------------- user id -------------------------------- */ --}}
            <input type="hidden" class="form-control" name="user_id" id="user_id" value="{{ auth()->user()->id }}">

            {{-- /* -------------------------------- category -------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Category <span class="text-danger">*</span></label>
              <select class="form-select select2 category" name="category_id" id="category_id" required>
                <option disabled selected value="">Open this select menu</option>
                @foreach($categories as $category)
                  <option
                  value="{{ $category->id }}"
                  data-input-file="{{ $category->input_file }}" 
                  data-input-location="{{ $category->input_location }}" 
                  data-input-number-plate="{{ $category->input_number_plate }}"
                  data-input-driver-code="{{ $category->input_driver_code }}"
                  data-sla="{{ $category->range_time }}"
                  >{{ $category->name }}</option>
                @endforeach
              </select>
              @error('category_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------------ number plate ------------------------------ */ --}}
            <div class="mb-3 input-number-plate" style="display: none;">
              <label class="form-label" for="">Number Plate <span class="text-danger">*</span></label>
              <select class="form-select select3" name="number_plate" id="number_plate" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($vehicles as $vehicle)
                  <option value="{{ $vehicle->number_plate }}">{{ $vehicle->number_plate }}</option>
                @endforeach
              </select>
              @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------------- driver code ------------------------------ */ --}}
            <div class="mb-3 input-driver-code" style="display: none;">
              <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
              <select class="form-select select3" name="driver_code" id="driver_code" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($drivers as $driver)
                  <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
                @endforeach
              </select>
              @error('driver_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------------- range time ------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Range Time <span class="text-danger">*</span> (deadline : <span id="placeDeadline"></span>)</label>
              <input type="number" class="form-control" name="range_time" id="rangetime" placeholder="rangetime" required>
              @error('range_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* --------------------------------- subject -------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Subject <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
              @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* --------------------------------- content -------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Content <span class="text-danger">*</span></label>
              <textarea class="form-control rounded-0 rounded-bottom quill" name="content" id="content" rows="3" placeholder="Content" required></textarea>
              @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* -------------------------------- location -------------------------------- */ --}}
            <div class="mb-3 input-location" style="display: none;">
              <input type="hidden" class="form-control" name="location" id="location">
              <input type="hidden" class="form-control" name="lat" id="lat">
              <input type="hidden" class="form-control" name="long" id="long">
              <div class="row g-3">
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Provinsi <span class="text-danger">*</span></label>
                  <select class="form-select select2" id="province" name="province" style="width: 100%;">
                    <option disabled selected value="">Open this select menu</option>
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

              {{-- /* ----------------------------------- map ---------------------------------- */ --}}
              <div id="map" class="mb-3" style="height: 400px; width: 100%;"></div>

              {{-- /* ---------------------------- location details ---------------------------- */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Location Details (Optional)</label>
                <textarea class="form-control" name="location_details" id="location_details" rows="3"></textarea>
                @error('location_details')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            </div>

            {{-- /* ------------------------------- attachment ------------------------------- */ --}}
            <div class="mb-3 input-file" style="display: none;">
              <label class="form-label" for="">Attachment (Optional)</label>
              <div class="drag-drop-image-uploader"></div>
              @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" id="submitButton">Submit</button>
          </div>
        </div>
      </div>

      {{-- /* --------------------------------- pemohon -------------------------------- */ --}}
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Pemohon</h5>

            {{-- /* ------------------------------ redio button select email or driver code ------------------------------ */ --}}
            <div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="pemohonSelectEmailOrDriverCode" value="email" id="pemohonSelectEmailOrDriverCode" checked>
                <label class="form-check-label">Email</label>
              </div>
              <div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="pemohonSelectEmailOrDriverCode" value="driverCode" id="pemohonSelectEmailOrDriverCode">
                <label class="form-check-label">Driver Code</label>
              </div>
            </div>
          </div>
          <div class="card-body">

            {{-- /* --------------------------------- channel -------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Source (Channel) <span class="text-danger">*</span></label>
              <select class="form-select select2" name="source_id" id="source_id">
                <option disabled selected value="">Open this select menu</option>
                @foreach ($sources as $source)
                  <option value="{{ $source->id }}">{{ $source->name }}</option>
                @endforeach
              </select>
              @error('source_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ---------------------------- div pemohon email --------------------------- */ --}}
            <div id="pemohonEmail">

              {{-- /* ---------------------------------- email --------------------------------- */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Email <span class="text-danger">*</span></label>
                <input type="email" class="form-control" name="email" id="email" placeholder="Email">
                @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>

              {{-- /* ---------------------------------- name ---------------------------------- */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Name (Optional)</label>
                <input type="text" class="form-control" name="name" id="name" placeholder="Name">
                @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="row g-3">

                {{-- /* ------------------------------ phone number ------------------------------ */ --}}
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Phone Number (Optional)</label>
                  <input type="number" class="form-control" name="phone_number" id="phoneNumber" placeholder="Phone Number">
                  @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>

                {{-- /* --------------------------------- gender --------------------------------- */ --}}
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Gender (Optional)</label>
                  <select class="form-select" name="gender" id="gender">
                    <option disabled selected value="">Open this select menu</option>
                    <option value="men">Men</option>
                    <option value="women">Women</option>
                  </select>
                  @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
            </div>

            {{-- /* ------------------------- div pemohon driver code ------------------------ */ --}}
            <div id="pemohonDriverCode">

              {{-- /* ------------------------------- driver code ------------------------------ */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Driver Code <span class="text-danger">*</span></label>
                <select class="form-select" name="driver_id" id="driver_code2">
                  <option disabled selected value="">Open this select menu</option>
                  @foreach($drivers as $driver)
                    <option value="{{ $driver->id }}">{{ $driver->driver_code }}</option>
                  @endforeach
                </select>
                @error('driver_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>

              {{-- /* ---------------------------------- email --------------------------------- */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Email (Optional)</label>
                <input type="email" class="form-control" data-name="email" id="email2" placeholder="Email">
                @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>

              {{-- /* ---------------------------------- name ---------------------------------- */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Name (Optional)</label>
                <input type="text" class="form-control" data-name="name" id="name2" placeholder="Name">
                @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>

              <div class="row g-3">
                {{-- /* ------------------------------ phone number ------------------------------ */ --}}
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Phone Number (Optional)</label>
                  <input type="number" class="form-control" data-name="phone_number" id="phoneNumber2" placeholder="Phone Number">
                  @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>

                {{-- /* --------------------------------- gender --------------------------------- */ --}}
                <div class="mb-3 col-md-6">
                  <label class="form-label" for="">Gender (Optional)</label>
                  <select class="form-select" data-name="gender" id="gender2">
                    <option disabled selected value="">Open this select menu</option>
                    <option value="men">Men</option>
                    <option value="women">Women</option>
                  </select>
                  @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>
@endsection
@push('scripts')
  {{-- /* ---------------------------------- draft --------------------------------- */ --}}
  <script>
    $(document).ready(function () {
      var countdown = 7;
        
        function updateCountdown() {
            $('#countdown-timer').text(countdown);
        }

        function decrementCountdown() {
            countdown--;
            if (countdown <= 0) {
                countdown = 7;
                saveDraft();
            }
            updateCountdown();
        }

        updateCountdown();

        var countdownInterval = setInterval(function () {
            decrementCountdown();
        }, 1000);

        function saveDraft() {
            $.ajax({
                type: 'POST',
                url: "{{ route('admin.ticket.save-draft') }}",
                data: {
                  _token: $('meta[name="csrf-token"]').attr('content'),
                  user_id: $('#user_id').val(),
                  category_id: $('#category_id').val(),
                  number_plate: $('#number_plate').val(),
                  driver_code: $('#driver_code').val(),
                  subject: $('#subject').val(),
                  content: $('#content').val(),
                  location: $('#location').val(),
                  lat: $('#lat').val(),
                  long: $('#long').val(),
                  province: $('#province').val(),
                  city: $('#city').val(),
                  district: $('#district').val(),
                  subdistrict: $('#subdistrict').val(),
                  location_details: $('#location_details').val(),
                  pemohonSelectEmailOrDriverCode: $('#pemohonSelectEmailOrDriverCode').val(),
                  email: $('#email').val(),
                  email: $('#email2').val(),
                  driver_id: $('#driver_code2').val(),
                  name: $('#name').val(),
                  phone_number: $('#phoneNumber').val(),
                  gender: $('#gender').val(),
                },
                headers: {
                  'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function (response) {
                    console.log('Ini adalah pesan panjang yang ditampilkan di konsol JavaScript. Anda dapat menggunakan console.log untuk menampilkan informasi, meng-debug kode, atau mengidentifikasi masalah dalam aplikasi Anda.');
                },
                error: function (error) {
                    console.error("error");
                }
            });
        }

        $('#save-draft').click(function () {
            saveDraft();
        });
    });
  </script>

  {{-- /* ---------------------- div show if selected category --------------------- */ --}}
  <script>
    function addDate(d){
      let res = moment().add(d, 'days').format('D-M-YYYY');
      console.log(res + ' ' + d)
      return res
    }
    $('#rangetime').on('change', function() {
      let deadline = addDate(parseInt($(this).val()))
      $("#placeDeadline").html(deadline)
      $("#rangetime2").html(deadline)
    })
    $('.category').on('change', function() {
      var selectedOption = $(this).find('option:selected');
      let deadline = addDate(parseInt(selectedOption.attr('data-sla')))
      $('#rangetime').val(selectedOption.attr('data-sla'));
      $("#placeDeadline").html(deadline)
      if (selectedOption.data('input-location') === 1) {
        $('.input-location').show();
        $('.input-location input').attr('required', 'required');
        $('.input-location select').prop('required', true);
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

  {{-- /* ---------------- provinces, cities, district, subdistrict ---------------- */ --}}
  <script type="text/javascript">
  let provinceName, cityName, districtName, subdistrictName
    $(document).ready(function () {

      /* -------------------------------- provinces ------------------------------- */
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

      /* --------------------------------- cities --------------------------------- */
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

      /* -------------------------------- district -------------------------------- */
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

      /* ------------------------------- subdistrict ------------------------------ */
      $('#subdistrict').on('change', function () {
          var subdistrictId = $(this).val();
          subdistrictName = $(this).children("option:selected").text();
          console.log(subdistrictName);
          initMap();
      });
    });
    
    /* ----------------------------------- pin ---------------------------------- */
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
            $(document).find('#pemohonEmail').find('input').each(function (idxsel, itemsel){
              $(itemsel).attr('name', $(itemsel).attr('data-name'))
            })
            $(document).find('#pemohonEmail').find('select').each(function (idxsel, itemsel){
              $(itemsel).attr('name', $(itemsel).attr('data-name'))
            })
            $(document).find('#pemohonEmail').find('textarea').each(function (idxsel, itemsel){
              $(itemsel).attr('name', $(itemsel).attr('data-name'))
            })
            $("#pemohonEmail").show();
            $("#pemohonDriverCode").hide();
            $("#pemohonDriverCode input").val('');
            $("#pemohonDriverCode select").val('');
            $(document).find('#pemohonDriverCode').find('input').each(function (idxsel, itemsel){
              $(itemsel).attr('data-name', $(itemsel).attr('name'))
            })
            $(document).find('#pemohonDriverCode').find('select').each(function (idxsel, itemsel){
              $(itemsel).attr('data-name', $(itemsel).attr('name'))
            })
            $(document).find('#pemohonDriverCode').find('textarea').each(function (idxsel, itemsel){
              $(itemsel).attr('data-name', $(itemsel).attr('name'))
            })
        } else if (selectedValue === "driverCode") {
          $(document).find('#pemohonDriverCode').find('input').each(function (idxsel, itemsel){
              $(itemsel).attr('name', $(itemsel).attr('data-name'))
            })
            $(document).find('#pemohonDriverCode').find('select').each(function (idxsel, itemsel){
              $(itemsel).attr('name', $(itemsel).attr('data-name'))
            })
            $(document).find('#pemohonDriverCode').find('textarea').each(function (idxsel, itemsel){
              $(itemsel).attr('name', $(itemsel).attr('data-name'))
            })

            $("#pemohonDriverCode").show();
            $("#pemohonEmail").hide();
            $("#pemohonEmail input").val('');
            $("#pemohonEmail select").val('');
            $("#pemohonDriverCode #driver_code2").select2();
            $(document).find('#pemohonEmail').find('input').each(function (idxsel, itemsel){
              $(itemsel).attr('data-name', $(itemsel).attr('name'))
            })
            $(document).find('#pemohonEmail').find('select').each(function (idxsel, itemsel){
              $(itemsel).attr('data-name', $(itemsel).attr('name'))
            })
            $(document).find('#pemohonEmail').find('textarea').each(function (idxsel, itemsel){
              $(itemsel).attr('data-name', $(itemsel).attr('name'))
            })
          }
      });
    });
  </script>

  {{-- /* ------------------------------ submit create ----------------------------- */ --}}
  <script>
    document.getElementById('draftTicket').addEventListener('keydown', function(e) {
      if (e.key === 'Enter') {
        e.preventDefault();
      }
    });

    document.getElementById('submitButton').addEventListener('click', function() {
      var form = document.getElementById('myForm');

      if (form.checkValidity()) {
        form.submit();
      }
    });
  </script>
@endpush