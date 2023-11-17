@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.image-uploader')
  @include('admin.templates.plugins.jquery-ui')
  @include('admin.templates.plugins.loading-overlay')
  @include('admin.templates.plugins.map')
  @include('admin.templates.plugins.quill')
  @include('admin.templates.plugins.select2')
  @include('admin.templates.plugins.datatable')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="d-flex justify-content-between">
    <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.ticket.index') }}" class="text-muted">Ticket</a></span> / Create</h4>
  </div>

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  @if(request()->input('ticket_type') == 'call')
    <div class="row mb-3">
      <div class="col-md-4 d-flex justify-content-start align-items-center">
        <div class="mt-auto">
          <button type="button" class="btn btn-danger" id="hang-up-button"><i class="fa-solid fa-phone-slash"></i> Hang Up</button>
          <button type="button" class="btn btn-warning" id="hold"><i class="fa-solid fa-phone-volume"></i> Hold</button>
        </div>
      </div>
      <div class="col-md-4 d-flex justify-content-center align-items-center">
        <div class="d-block text-center">
          <div class="">Time:</div>
          <h4 class="mb-0 fw-bold text-danger" id="countdown">00:00:00</h4>
        </div>
      </div>
      <div class="col-md-4 d-flex justify-content-end align-items-center gap-1">
        <div id="redial" class="btn btn-info mt-auto"><i class="fa-solid fa-phone"></i> Redial</div>
        <div class="d-block text-center">
          <div class="mb-0">Status :</div>
          <div id="status" class="btn btn-success">Active</div>
        </div>
      </div>
    </div>
  @endif

  {{-- /* ---------------------------------- form ---------------------------------- */ --}}
  <form id="draftTicket" action="{{ route('admin.ticket.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="row">
      
      {{-- /* --------------------------------- pemohon -------------------------------- */ --}}
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Caller</h5>

            <div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" value="" id="showDriverCode">
                <label class="form-check-label">
                  Driver Code
                </label>
              </div>
            </div>
          </div>
          <div class="card-body">

            {{-- /* --------------------------------- channel -------------------------------- */ --}}
            <div class="mb-3" style="display: none">
              <label class="form-label" for="">Source (Channel)</label>
              <select class="form-select select3" name="source_id" id="source_id">
                <option disabled selected value="">Open this select menu</option>
                @foreach ($sources as $source)
                  <option value="{{ $source->id }}">{{ $source->name }}</option>
                @endforeach
              </select>
              @error('source_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------- div pemohon driver code ------------------------ */ --}}
            <div class="mb-3" id="driverCode">
              <label class="form-label" for="">Driver Code (Optional)</label>
              <select class="form-select select3" name="driver_id" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($drivers as $driver)
                  <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
                @endforeach
              </select>
              @error('driver_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------------ phone number ------------------------------ */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="phone_number" id="phoneNumber" placeholder="Phone Number" @if(request()->input('ticket_type') == 'call') readonly value="{{ request()->input('phone_number') }}" @endif required>
              @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ---------------------------------- email --------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Email (Optional)</label>
              <input type="email" class="form-control" name="email" id="email" placeholder="Email">
              @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ---------------------------------- name ---------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Name (Optional)</label>
              <input type="text" class="form-control" name="name" id="name" placeholder="Name">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* --------------------------------- gender --------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Gender (Optional)</label>
              <select class="form-select" name="gender" id="gender">
                <option disabled selected value="">Open this select menu</option>
                <option value="men">Men</option>
                <option value="women">Women</option>
              </select>
              @error('gender')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div id="divFollowUp" style="display: none;">
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#followUp">Follow Up</button>
            </div>
          </div>
        </div>
      </div>

      {{-- ticket --}}
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ticket</h5>
          </div>
          <div class="card-body">
            {{-- /* --------------------------------- user id -------------------------------- */ --}}
            <input type="hidden" class="form-control" name="user_id" id="user_id" value="{{ auth()->user()->id }}">
            
            {{-- /* ---------------------------------- omni ---------------------------------- */ --}}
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

            {{-- /* ---------------------------------- call ---------------------------------- */ --}}
            @elseif(request()->input('ticket_type') == 'call')
              <input type="hidden" class="form-control" name="ticket_type" value="call">
            @else
              <input type="hidden" class="form-control" name="ticket_type" value="ticket">
            @endif

            {{-- /* -------------------------------- category -------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Category <span class="text-danger">*</span></label>
              {{-- <select class="form-select select2 category" name="category_id" id="category" required> --}}
              <select class="form-select select2" name="category_id" id="category" style="width: 100%" required>
                <option disabled selected value="">Open this select menu</option>
                @foreach($categories as $category)
                  <option value="{{ $category->id }}" data-input-location="{{ $category->input_location }}" data-input-file="{{ $category->input_file }}" data-input-number-plate="{{ $category->input_number_plate }}" data-input-driver-code="{{ $category->input_driver_code }}" data-input-range-time="{{ $category->range_time }}">{{ $category->name }}</option>
                @endforeach
              </select>
              @error('category_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="subcategoryContainer" style="display: none;">
              <label class="form-label" for="">Subcategory (Optional)</label>
              <select class="form-select select2" name="subcategory_id" id="subcategory" style="width: 100%"></select>
              @error('subcategory_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* --------------------------- input number plate --------------------------- */ --}}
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

            {{-- /* ---------------------------- input driver code --------------------------- */ --}}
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

            {{-- /* ------------------------------- range time ------------------------------- */ --}}
            {{-- <div class="mb-3">
              <label class="form-label" for="">Range Time (deadline : <span id="placeDeadline"></span>) <span class="text-danger">*</span></label>
              <div class="input-group">
                <input type="number" class="form-control" placeholder="Range Time" name="range_time" id="rangetime">
                <span class="input-group-text">Hours</span>
              </div>
              @error('range_time')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div> --}}

            {{-- /* --------------------------- input range time --------------------------- */ --}}
            <div class="mb-3" id="inputRangeTimeContainer" style="display: none;">
              <label class="form-label" for="">Range Time</label>
              <input type="number" class="form-control" name="range_time" id="rangetime">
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

            {{-- /* -------------------------------- input location -------------------------------- */ --}}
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

              {{-- /* ----------------------------------- map ---------------------------------- */ --}}
              <div id="map" class="mb-3" style="height: 400px; width: 100%;"></div>

              {{-- /* ---------------------------- location details ---------------------------- */ --}}
              <div class="mb-3">
                <label class="form-label" for="">Location Details (Optional)</label>
                <textarea class="form-control" name="location_details" id="location_details" rows="3"></textarea>
                @error('location_details')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            </div>

            {{-- /* ------------------------------- input file ------------------------------- */ --}}
            <div class="mb-3" id="inputFileContainer" style="display: none;">
              <label class="form-label" for="">Attachment (Optional)</label>
              <div class="drag-drop-image-uploader"></div>
              @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" id="submitButton">Submit</button>
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

{{-- /* ---------------------------- modal detail log ---------------------------- */ --}}
<div class="modal fade" id="followUp" tabindex="-1" style="padding-left: 0px;" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Follow Up</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table class="table row-border hover compact datatable" style="width: 100%;">
          <thead>
            <tr>
              <th>No.</th>
              <th>Status</th>
              <th>Priority</th>
              <th>Channel</th>
              <th>Category</th>
              <th>Ticket Code</th>
              <th>Subject</th>
              <th>Target time</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($tickets as $ticket)
              @if($ticket->detailTicket->phone_number == '')
                @php
                  $latestHistory = $ticket->ticketHistories->where('status', 1)->last();
                  $activityId = $latestHistory ? $latestHistory->activity_id : null;
                @endphp
                <tr class="
                  @if (in_array(auth()->user()->role_id, [1, 2, 3]))
                    @if ($ticket->ticketHistories->last() && 
                      $ticket->ticketHistories->last()->status == 1 && 
                      is_null($ticket->ticketHistories->last()->read_by)) table-active
                    @endif
                  @elseif (auth()->user()->division_id == $ticket->ticketHistories->last()->division_id &&
                    is_null($ticket->ticketHistories->last()->read_by) &&
                    $ticket->ticketHistories->last()->status == 1 && 
                    $ticket->ticketHistories->last()->activity_id == 2) table-active
                  @endif
                ">
                  <td class="text-truncate" style="max-width: 200px;">{{ $loop->iteration }}</td>
                  <td>
                    @if($activityId === 1)
                      <span class="badge bg-primary">Open</span>
                    @elseif($activityId === 2)
                    <div class="text-center">
                      <span class="badge bg-info">
                        <span>Forwarding</span>
                        <br>
                        <small>
                          @if ($ticket->ticketHistories->last()->user_id !== null)
                            to {{ $ticket->ticketHistories->last()->user->name }}
                          @elseif ($ticket->ticketHistories->last()->division_id !== null)
                            to {{ $ticket->ticketHistories->last()->division->name }}
                          @endif
                        </small>
                      </span>
                    </div>
                    @elseif($activityId === 3)
                      <span class="badge bg-warning">Process</span>
                    @elseif($activityId === 4)
                      <span class="badge bg-success">Done</span>
                    @elseif($activityId === 5)
                      <span class="badge bg-secondary">Closed</span>
                    @elseif($activityId === 6)
                      <span class="badge bg-danger">Re-Open</span>
                    @endif
                  </td>
                  <td>
                    @if($ticket->category->priority_id == 1)
                      <span class="badge bg-success">Low</span>
                    @elseif($ticket->category->priority_id == 2)
                      <span class="badge bg-warning">Medium</span>
                    @elseif($ticket->category->priority_id == 3)
                      <span class="badge bg-danger">High</span>
                    @endif
                  </td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->detailTicket->source->name ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->Category->name ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->ticket_code ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->detailTicket->subject ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">
                    <span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->range_time)->diffForHumans() }}</span>
                  </td>
                  <td>
                    @if(auth()->user()->hasPermission('ticket-show'))
                      <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                    @endif
                  </td>
                </tr>
              @endif
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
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
          var inputLocation = $('#subcategory').find(':selected').data('input-location') !== undefined ?
              $('#subcategory').find(':selected').data('input-location') :
              $('#category').find(':selected').data('input-location');

          var inputFile = $('#subcategory').find(':selected').data('input-file') !== undefined ?
              $('#subcategory').find(':selected').data('input-file') :
              $('#category').find(':selected').data('input-file');

          var inputNumberPlate = $('#subcategory').find(':selected').data('input-number-plate') !== undefined ?
              $('#subcategory').find(':selected').data('input-number-plate') :
              $('#category').find(':selected').data('input-number-plate');

          var inputDriverCode = $('#subcategory').find(':selected').data('input-driver-code') !== undefined ?
              $('#subcategory').find(':selected').data('input-driver-code') :
              $('#category').find(':selected').data('input-driver-code');

          var inputRangeTime = $('#subcategory').find(':selected').data('input-range-time') !== undefined ?
                $('#subcategory').find(':selected').data('input-range-time') :
                $('#category').find(':selected').data('input-range-time');
              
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






















  {{-- <script>
    $(document).ready(function() {
      $('#category_id').change(function() {
          var categoryID = $(this).val();
          if (categoryID) {
              $.ajax({
                  type: "GET",
                  url: "{{ route('admin.get-subcategories', ':categoryID') }}".replace(':categoryID', categoryID),
                  success: function(subcategories) {
                      if (subcategories.length > 0) {
                          $('#subcategory').show();
                          $('#subcategory_id').empty();
                          $.each(subcategories, function(key, value) {
                              $('#subcategory_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                          });
                          $('#subcategory_id').trigger('change'); // Trigger subcategory change to handle associated data
                      } else {
                          displayCategoryData(categoryID);
                      }
                  }
              });
          } else {
              $('#subcategory').hide();
              $('#subcategory_id').empty();
          }
      });

      // Handle displaying data attributes for the selected category
      $('#subcategory_id').change(function() {
          var selectedSubCategoryID = $(this).val();
          if (!selectedSubCategoryID) {
              var categoryID = $('#category_id').val();
              displayCategoryData(categoryID);
          }
      });

      function displayCategoryData(categoryID) {
          // Replace this section with your logic to display the category data attributes
          // You can access category attributes based on the selected categoryID
          // For instance:
          var selectedCategory = $('option[value="' + categoryID + '"]', '#category_id');
          var input_file = selectedCategory.data('input-file');
          var input_location = selectedCategory.data('input-location');
          var input_number_plate = selectedCategory.data('input-number-plate');
          var input_driver_code = selectedCategory.data('input-driver-code');
          var range_time = selectedCategory.data('sla');

          // Display or use these variables as needed (e.g., update HTML elements or perform other actions)
          // Example: $('#someElement').text(input_file);
      }
    });
  </script> --}}

  <script>
    function checkInputs() {
      const phoneNumber = document.querySelector('[name="phone_number"]').value;
      const email = document.querySelector('[name="email"]').value;
      const name = document.querySelector('[name="name"]').value;
      // const gender = document.querySelector('[name="gender"]').value;

      if (phoneNumber && email && name) {
        document.getElementById('divFollowUp').style.display = 'block';
      } else {
        document.getElementById('divFollowUp').style.display = 'none';
      }
    }

    const inputElements = document.querySelectorAll('input, select');
    inputElements.forEach(function (element) {
      element.addEventListener('input', checkInputs);
    });
  </script>

  {{-- driver code --}}
  <script>
    $(document).ready(function() {
      $('#driverCode').hide();
      $('#driverCode select').html('');
    
      $('#showDriverCode').change(function() {
        if ($(this).is(':checked')) {
            $('#driverCode').show();
            var selectOptions = '<option disabled selected value="">Open this select menu</option>';
            @foreach($drivers as $driver)
                selectOptions += '<option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>';
            @endforeach
            $('#driverCode select').html(selectOptions);
        } else {
            $('#driverCode').hide();
            $('#driverCode select').html('');
        }
      });
    });
  </script>

  {{-- /* ---------------------------------- draft --------------------------------- */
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
  </script> --}}

  {{-- /* ---------------------- div show if selected category --------------------- */ --}}
  <script>
    function addDate(h) {
      let res = moment().add(h, 'hours').format('D-M-YYYY H:mm:ss');
      console.log(res + ' ' + h);
      return res;
    }

    $('#rangetime').on('change', function() {
      let deadline = addDate(parseInt($(this).val()));
      $("#placeDeadline").html(deadline);
      $("#rangetime2").html(deadline);
    });

    // $('.category').on('change', function() {
    //   var selectedOption = $(this).find('option:selected');
    //   let deadline = addDate(parseInt(selectedOption.attr('data-sla')))
    //   $('#rangetime').val(selectedOption.attr('data-sla'));
    //   $("#placeDeadline").html(deadline)
    //   if (selectedOption.data('input-location') === 1) {
    //     $('.input-location').show();
    //     $('.input-location input').attr('required', 'required');
    //     $('.input-location .required').prop('required', true);
    //   } else {
    //     $('.input-location').hide();
    //     $('.input-location input').val('');
    //     $('.input-location textarea').val('');
    //   }

    //   if (selectedOption.data('input-file') === 1) {
    //     $('.input-file').show();
    //     $(document).find('.drag-drop-image-uploader').html('')
    //     $('.drag-drop-image-uploader').imageUploader({
    //       imagesInputName: 'attachment',
    //     });
    //   } else {
    //     $('.input-file').hide();
    //     $(document).find('.drag-drop-image-uploader').html('')
    //   }

    //   if (selectedOption.data('input-number-plate') === 1) {
    //     $('.input-number-plate').show();
    //     $('.input-number-plate .required').prop('required', true);
    //   } else {
    //     $('.input-number-plate').hide();
    //     $('.input-number-plate select').val('');
    //   }

    //   if (selectedOption.data('input-driver-code') === 1) {
    //     $('.input-driver-code').show();
    //     $('.input-driver-code .required').prop('required', true);
    //   } else {
    //     $('.input-driver-code').hide();
    //     $('.input-driver-code select').val('');
    //   }
    // });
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
                      $('#gender').val(data.gender).trigger('change');
                  }
              });
          }
      });
    });
  </script>

  {{-- /* ---------------------------- get user by phone number --------------------------- */ --}}
  <script>
    $(document).ready(function () {
      $("#phoneNumber").autocomplete({
          source: function (request, response) {
              $.get('/admin/get-user-phone-numbers', { term: request.term }, function (data) {
                  response(data);
              });
          },
          minLength: 5,
          select: function (event, ui) {
              var selectedPhoneNumber = ui.item.value;
              $.get('/admin/get-user-by-phone-number', { phone_number: selectedPhoneNumber }, function (data) {
                  if (data) {
                      $('#name').val(data.name);
                      $('#email').val(data.email);
                      $('#gender').val(data.gender).trigger('change');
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
            $('#name').val(data.name);
            $('#email').val(data.email);
            $('#phoneNumber').val(data.phone_number);
            $('#gender').val(data.gender);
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

  <script>
    const extNow = "{{auth()->user()->extension ?? ''}}"
    $(document).ready(function() {
      var timerValue = 0;
      var timerIsRunning = true;
      var timerInterval;

      function startTimer() {
        timerIsRunning = true;
        timerInterval = setInterval(function() {
          timerValue++;
          updateTimerDisplay(timerValue);
        }, 1000);
        // Update the status text to "Active" and change the class to "btn-success"
        $("#status").text("Active").removeClass("btn-danger").addClass("btn-success");
      }

      function stopTimer() {
        clearInterval(timerInterval);
        timerIsRunning = false;
        // Update the status text to "Stopped" and change the class to "btn-danger"
        $("#status").text("Stopped").removeClass("btn-success").addClass("btn-danger");
      }

      function updateTimerDisplay(timeInSeconds) {
        var hours = Math.floor(timeInSeconds / 3600);
        var minutes = Math.floor((timeInSeconds % 3600) / 60);
        var seconds = timeInSeconds % 60;

        var formattedTime = pad(hours, 2) + ":" + pad(minutes, 2) + ":" + pad(seconds, 2);

        $("#countdown").text(formattedTime);
      }

      function pad(number, width) {
        var str = number + "";
        while (str.length < width) {
          str = "0" + str;
        }
        return str;
      }

      startTimer();

      $("#redial").hide();
      $("#hang-up-button").click(function(event) {
        event.preventDefault();
        if (timerIsRunning) {
          stopTimer();
          // $("#redial").show();
          $("#hang-up-button").prop('disabled', true);
          $("#hold").prop('disabled', true);
          $.ajax({
            url: '/dropping-call/'+ extNow,
            type: 'GET',
            data: {},
            success: function (response) {
                console.log('status berubah', status)
            },
            error: function (error) {
            }
        });
        } else {
          startTimer();
          // $("#redial").hide();
          $("#hang-up-button").prop('disabled', false);
        }
      });

      // Add click event handler for the "Hold" button
      $("#hold").click(function() {
        if ($("#status").text() === "Active") {
          $("#status").text("Hold").removeClass("btn-success").addClass("btn-warning");
          $("#hold").html('<i class="fa-solid fa-phone-volume"></i> Unhold').removeClass("btn-warning").addClass("btn-success");
          $.ajax({
            url: '/pause/'+ extNow,
            type: 'GET',
            data: {},
            success: function (response) {
                
            },
            error: function (error) {
            }
          });
        } else if ($("#status").text() === "Hold") {
          $("#status").text("Active").removeClass("btn-warning").addClass("btn-success");
          $("#hold").html('<i class="fa-solid fa-phone-volume"></i> Hold').removeClass("btn-success").addClass("btn-warning");
          $.ajax({
            url: '/unpause/'+ extNow,
            type: 'GET',
            data: {},
            success: function (response) {
                
            },
            error: function (error) {
            }
          });
        }
      });
    });
  </script>
@endpush