@extends('admin.templates.pages')
@section('title')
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
          <button type="button" class="btn btn-danger" id="hang-up-button" data-normal="1"><i class="fa-solid fa-phone-slash"></i> Hang Up</button>
          <button type="button" class="btn btn-warning" id="hold"><i class="fa-solid fa-hand"></i> Hold</button>
        </div>
      </div>
      <div class="col-md-4 d-flex justify-content-center align-items-center">
        <div class="d-block text-center">
          <div class="">Time:</div>
          <h4 class="mb-0 fw-bold text-danger" id="countdown">00:00:00</h4>
        </div>
      </div>
      <div class="col-md-4 d-flex justify-content-end align-items-center gap-1">
        {{-- <div id="redial" class="btn btn-info mt-auto"><i class="fa-solid fa-phone"></i> Redial</div> --}}
        <button id="doCallTrans" class="btn mt-auto btn-info" data-bs-toggle="modal" disabled data-bs-target="#dialPadNumberModal"><i class="fa-solid fa-phone"></i> Make Call + transfer</button>
        {{-- <button id="transfer" class="btn mt-auto btn-outline-info hidden" data-bs-toggle="modal" disabled data-bs-target="#dialPadNumberModal"><i class="fa-solid fa-sign-out"></i> Transfer</button> --}}
        <div class="d-block text-center">
          <div class="mb-0">Status :</div>
          <div id="status" class="btn btn-success">Active</div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="dialPadNumberModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="dialLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-header">
              <h1 class="modal-title fs-5" id="dialLabel">Dial Pad Number</h1>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" onclick="clearAllInput();"></button>
            </div>
            <div class="modal-body">
              <div class="d-flex justify-content-center" style="width: 100%;">
                <div class="btn-group-vertical" role="group" style="width: 100%;" aria-label="Basic example">
                  <input class="text-center form-control-lg mb-3 border-1" style="width: 100%;" id="inputPhoneNumber" placeholder="Enter the phone number or contact name" autocomplete="off">
                  <div class="btn-group">
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('1');">1</button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('2');">2</button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('3');">3</button>
                  </div>
                  <div class="btn-group">
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('4');">4</button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('5');">5</button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('6');">6</button>
                  </div>
                  <div class="btn-group">
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('7');">7</button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('8');">8</button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('9');">9</button>
                  </div>
                  <div class="btn-group">
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="removeLastDigit();"><i class="fa-solid fa-xmark"></i></button>
                    <button type="button" class="btn btn-outline-dark" style="width: 30%; height: 50px;" onclick="appendToInput('0');">0</button>

                    <button type="button" class="btn btn-outline-dark triggerNextCall" id="transCall" style="width: 30%; height: 50px;"><i class="fa-solid fa-phone"></i> Call</button>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="modal fade" id="callingModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-sm">
          <div class="modal-content">
            <div class="modal-body">
              <div class="h-100 d-flex flex-column justify-content-between gap-3">
                <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto" height="100" width="100" id="uploadedAvatar">
                <h4 class="mb-0 text-center" id="callingNumber"></h4>
                <div class="mb-0 text-center text-danger" id="callingTime">Waiting...</div>
                <div class="text-center">
                  <button type="button" class="btn btn-secondary cancelTransfer" data-bs-dismiss="modal" style="display:none"><i class="fa fa-arrow-left"></i> Batalkan</button>
                  <button type="button" class="btn btn-danger doTransferBtn" onclick="hangupCalling(1);"><i class="fa-solid fa-phone"></i> Do Transfer</button>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
  @endif

  {{-- /* ---------------------------------- form ---------------------------------- */ --}}
  <form id="formTicket" action="{{ route('admin.ticket.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="hidden" class="form-control" name="status" value="1">
    <input type="hidden" class="form-control" name="ticket_id" id="ticket_id" value="">
    <input type="hidden" class="form-control" name="response_ticket" id="response_ticket" value="">
    <div class="row">

      {{-- /* --------------------------------- pemohon -------------------------------- */ --}}
      <div class="col-md-5">
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Customer</h5>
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

            {{-- /* ---------------------------------- name ---------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Name (Optional)</label>
              <input type="text" class="form-control" name="name" id="name" placeholder="Name">
              @error('name')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ------------------------------ phone number ------------------------------ */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Phone Number <span class="text-danger">*</span></label>
              <input type="number" class="form-control" name="phone_number" @if(request()->input('ticket_type') == 'call') id="" @else id="phoneNumber" @endif placeholder="Phone Number" @if(request()->input('ticket_type') == 'call') readonly value="{{ request()->input('phone_number') }}" @endif @if(request()->input('ticket_type') == 'omni') value="{{ request()->input('account_uniq_id') }}" @endif required>
              @error('phone_number')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            {{-- /* ---------------------------------- email --------------------------------- */ --}}
            <div class="mb-3">
              <label class="form-label" for="">Email <span class="text-danger">*</span></label>
              <input type="email" class="form-control" name="email" id="email" placeholder="Email" required>
              @error('email')<div class="form-text text-danger">{{ $message }}</div>@enderror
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

            <div>
              <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#followUp"><i class="fa fa-search"></i> Follow Up</button>
            </div>
          </div>
        </div>
      </div>

      {{-- ticket --}}
      <div class="col-md-7">
        <div class="card">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Ticket</h5>
            <button type="button" class="btn btn-danger float-right" id="saveDraftButton"><i class="fa-solid fa-floppy-disk"></i> Save Draft</button>
            {{-- <button type="submit" class="btn btn-danger float-right" id="saveDraftButton" onclick="setTicketType(3)"><i class="fa-solid fa-floppy-disk"></i> Save Draft</button> --}}
          </div>
          <div class="card-body">
            {{-- /* --------------------------------- user id -------------------------------- */ --}}
            <input type="hidden" class="form-control" name="user_id" id="user_id" value="{{ auth()->user()->id }}">

            {{-- /* ---------------------------------- omni ---------------------------------- */ --}}
            @if(request()->input('ticket_type') == 'omni')
            <input type="hidden" class="form-control" name="ticket_type" value="omni">
            <input type="hidden" class="form-control" name="customer_messages" value="{{ implode(',', request()->input('checked_values', [])) }}">
            <div class="mb-3">
              <label class="form-label" for="">Customer ID <span class="text-danger">*</span></label>
              <input readonly type="text" class="form-control" name="customer_id" value="{{ request()->input('customer_id') }}" placeholder="Source" @if(request()->input('ticket_type') == 'omni') required @endif>
              @error('customer_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
              <label class="form-label" for="">Source (Channel) <span class="text-danger">*</span></label>
              <select disabled class="form-select select3" name="source_id" id="source_id" @if(request()->input('ticket_type') == 'omni') required @endif>
                <option disabled selected value="">Open this select menu</option>
                @foreach ($sources as $source)
                  <option value="{{ $source->id }}" @if(strtolower(request()->input('channel')) == strtolower($source->channel))@selected(true)@endif>{{ $source->name }}</option>
                @endforeach
              </select>
              @error('source_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>
            <div class="d-none">
              <label class="form-label" for="">Source (Channel) <span class="text-danger">*</span></label>
              <select class="form-select select3" name="source_id" id="source_id" @if(request()->input('ticket_type') == 'omni') required @endif>
                <option disabled selected value="">Open this select menu</option>
                @foreach ($sources as $source)
                  <option value="{{ $source->id }}" @if(strtolower(request()->input('channel')) == strtolower($source->channel))@selected(true)@endif>{{ $source->name }}</option>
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
              <label class="form-label" for="">Ticket Code <span class="text-danger">*</span></label>
              <input readonly type="text" class="form-control" name="ticket_code" placeholder="Ticket Code" value="{{ $ticketCode->ticket_code }}" required>
              @error('ticket_code')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label" for="">Category <span class="text-danger">*</span></label>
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

            <div class="mb-3" id="inputNumberPlateContainer" style="display: none;">
              <label class="form-label" for="">Number Plate (Optional)</label>
              <select class="form-select select3" name="number_plate" id="number_plate" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($vehicles as $vehicle)
                  <option value="{{ $vehicle->number_plate }}">{{ $vehicle->number_plate }}</option>
                @endforeach
              </select>
              @error('number_plate')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputDriverCodeContainer" style="display: none;">
              <label class="form-label" for="">Driver Code / Name (Optional)</label>
              <select class="form-select select3" name="driver_code" id="driver_code" style="width: 100%;">
                <option disabled selected value="">Open this select menu</option>
                @foreach($drivers as $driver)
                  <option value="{{ $driver->driver_code }}">{{ $driver->driver_code }}</option>
                @endforeach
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
              <input type="text" class="form-control" name="subject" id="subject" placeholder="Subject" required>
              @error('subject')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3">
              <label class="form-label" for="">Content <span class="text-danger">*</span></label>
              <textarea class="form-control rounded-0 rounded-bottom" name="content" id="content" rows="3" placeholder="Content" required></textarea>
              @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            <div class="mb-3" id="inputLocationContainer" style="display: none;">
              <input type="hidden" class="form-control" name="location" id="location">
              <input type="hidden" class="form-control" name="lat" id="lat">
              <input type="hidden" class="form-control" name="long" id="long">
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

              <div id="map" class="mb-3" style="height: 400px; width: 100%;"></div>

              <div class="mb-3">
                <label class="form-label" for="">Location Details (Optional)</label>
                <textarea class="form-control" name="location_details" id="location_details" rows="3"></textarea>
                @error('location_details')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
            </div>

            <div class="mb-3" id="inputFileContainer" style="display: none;">
              <label class="form-label" for="">File</label>
              <div id="inputMultipleFileContainer"></div>
              <button type="button" class="btn btn-icon btn-primary" onclick="addInput()"><i class="fa fa-plus"></i></button>
              @error('attachment')<div class="form-text text-danger">{{ $message }}</div>@enderror
            </div>

            @if(request()->input('ticket_type') == 'call')
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary Re2Mi3Do1@z" disabled><i class="fa fa-arrow-left"></i> Cancel</a>
            @else
                <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary"><i class="fa fa-times"></i> Cancel</a>
            @endif
            <button type="submit" style="float: right" class="btn btn-success" id="submitTicketButton"><i class="fa fa-paper-plane"></i> Submit</button>
            {!! request()->input('ticket_type') == 'call' ? '<p class="text-danger text-right" id="textStatPhone"><br>*Ket : Tombol submit dapat aktif ketika status telepon mati</p>' : '' !!}
          </div>
        </div>
      </div>
    </div>
  </form>
</div>

{{-- /* ---------------------------- modal follow up ---------------------------- */ --}}
<div class="modal fade" id="followUp" tabindex="-1" style="padding-left: 0px;" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Follow Up</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
            <table class="table datatable" style="width: 100%;">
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
                @php
                  $latestHistory = $ticket->ticketHistories->where('status', 1)->last();
                  $activityId = $latestHistory ? $latestHistory->activity_id : null;
                @endphp
                <tr class="
                  @if($ticket->status == 1)
                    @if (in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                      @if ($ticket->ticketHistories->last() && $ticket->ticketHistories->last()->status == 1 && is_null($ticket->ticketHistories->last()->read_by)) table-active @endif
                    @elseif (auth()->user()->division_id == $ticket->ticketHistories->last()->division_id &&
                      is_null($ticket->ticketHistories->last()->read_by) && $ticket->ticketHistories->last()->status == 1 && $ticket->ticketHistories->last()->activity_id == 2) table-active
                    @endif
                  @else
                  @endif
                ">
                  <td class="text-truncate" style="max-width: 200px;">{{ $loop->iteration }}</td>
                  <td>
                    @if($ticket->status == 1)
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
                    @else
                      <span class="badge bg-secondary">Inactive</span>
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
                  <td>
                    @if($ticket->type == 1)
                      <span class="badge bg-primary">Ticket</span>
                    @elseif($ticket->type == 2)
                      <span class="badge bg-warning">Call</span>
                    @elseif($ticket->type == 3)
                      <span class="badge bg-danger">Omni</span>
                    @endif
                  </td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->Category->name ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->ticket_code ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->detailTicket->subject ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">
                    <span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->start_time)->addHours($ticket->Category->range_time)->diffForHumans() }}</span>
                  </td>
                  <td class="text-truncate" style="max-width: 200px;">
                    <form action="{{ route('admin.ticket.destroy', $ticket->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      @if(auth()->user()->hasPermission('ticket-show'))
                      <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                      @endif
                      @if($ticket->status == 1)
                        @if ($activityId === 1)
                          @if(auth()->user()->hasPermission('ticket-edit'))
                          <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                          @endif
                        @endif
                        @if (auth()->user()->role_id === 1)
                          @if(auth()->user()->hasPermission('ticket-delete'))
                            <button type="button" class="btn btn-sm btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                          @endif
                        @endif
                      @endif
                    </form>
                  </td>
                </tr>
              @endforeach
              </tbody>
            </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
$(document).ready(function () {
    $("#saveDraftButton").on("click", function () {
        document.querySelector('input[name="response_ticket"]').value = 'draft';
        document.querySelector('input[name="status"]').value = 3;
        document.querySelector('select[name="category_id"]').removeAttribute('required');
        document.querySelector('input[name="subject"]').removeAttribute('required');
        document.querySelector('textarea[name="content"]').removeAttribute('required');
        document.querySelector('input[name="phone_number"]').removeAttribute('required');
        document.querySelector('input[name="email"]').removeAttribute('required');
        var formData = $("#formTicket").serialize();

        var ticketId = document.querySelector('input[name="ticket_id"]').value;
        if (ticketId === "") {
            $.ajax({
                type: "POST",
                url: "{{ route('admin.ticket.store') }}",
                data: formData,
                success: function (response) {
                    console.log(response);

                    document.querySelector('input[name="ticket_id"]').value = response.ticket_id;

                    alert("Your draft has been saved successfully.");
                },
                error: function (error) {
                    console.error(error);

                    alert("There was an error while saving your draft. Please try again.");
                }
            });
        } else {
            $.ajax({
                type: "PUT",
                url: "/admin/ticket/" + ticketId,
                data: formData,
                success: function (response) {
                    console.log(response);

                    document.querySelector('input[name="ticket_id"]').value = response.ticket_id;

                    alert("Your draft has been saved successfully.");
                },
                error: function (error) {
                    console.error(error);

                    alert("There was an error while saving your draft. Please try again.");
                }
            });
        }
    });
});
</script>
<script>
window.onload = function() {
    var statusDiv = document.getElementById("status");

    var submitButton = document.getElementById("submitTicketButton");

    @if (request()->input('ticket_type') == 'call')
        if (statusDiv.textContent.trim() === "Active") {
            submitButton.disabled = true;
        } else {
            submitButton.disabled = false;
        }
    @else
        if (statusDiv.textContent.trim() === "Active") {
            submitButton.disabled = false;
        } else {
            submitButton.disabled = true;
        }
    @endif
};
  function setTicketType(value) {
    document.querySelector('input[name="status"]').value = value;
    document.querySelector('select[name="category_id"]').removeAttribute('required');
    document.querySelector('input[name="subject"]').removeAttribute('required');
    document.querySelector('textarea[name="content"]').removeAttribute('required');
    document.querySelector('input[name="phone_number"]').removeAttribute('required');
    document.querySelector('input[name="email"]').removeAttribute('required');
    document.querySelector('form').submit();
  }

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
      $('#phoneNumber').on('keyup', function () {
          var phoneNumber = $(this).val();

          $.ajax({
              url: "{{ env("APP_URL") }}/follow-up-by-phone-number",
              method: 'GET',
              data: { phone_number: phoneNumber },
              success: function (data) {
                  $('#tbodyFollowUp').empty();

                  data.tickets.forEach(function (ticket, index) {
                      var rowClass = '';
                      var activityId = ticket.latestHistory ? ticket.latestHistory.activity_id : null;

                      var row = `
                          <tr class="${rowClass}">
                              <td class="text-truncate" style="max-width: 200px;">${index + 1}</td>
                              <td>${getStatusBadge(activityId)}</td>
                              <td>${getPriorityBadge(ticket.category.priority_id)}</td>
                              <td class="text-truncate" style="max-width: 200px;">${ticket.detailTicket.source.name || '-'}</td>
                              <td class="text-truncate" style="max-width: 200px;">${ticket.category.name || '-'}</td>
                              <td class="text-truncate" style="max-width: 200px;">${ticket.ticket_code || '-'}</td>
                              <td class="text-truncate" style="max-width: 200px;">${ticket.detailTicket.subject || '-'}</td>
                              <td class="text-truncate" style="max-width: 200px;">
                                  <span class="badge bg-danger">${moment(ticket.range_time).fromNow()}</span>
                              </td>
                              <td>
                                  ${getActionButton(ticket)}
                              </td>
                          </tr>
                      `;

                      $('#followUp tbody').append(row);
                  });
              },
              error: function (error) {
                  console.error(error);
              }
          });
      });

      function getStatusBadge(activityId) {
        switch (activityId) {
          case 1:
              return '<span class="badge bg-primary">Open</span>';
          case 2:
              return `
                  <div class="text-center">
                      <span class="badge bg-info">
                          <span>Forwarding</span>
                          <br>
                          <small>
                              ${getForwardingDetails(ticket)}
                          </small>
                      </span>
                  </div>`;
          case 3:
              return '<span class="badge bg-warning">Process</span>';
          case 4:
              return '<span class="badge bg-success">Done</span>';
          case 5:
              return '<span class="badge bg-secondary">Closed</span>';
          case 6:
              return '<span class="badge bg-danger">Re-Open</span>';
          default:
              return '';
        }
      }

    function getForwardingDetails(ticket) {
      if (ticket.ticketHistories.last().user_id !== null) {
          return `to ${ticket.ticketHistories.last().user.name}`;
      } else if (ticket.ticketHistories.last().division_id !== null) {
          return `to ${ticket.ticketHistories.last().division.name}`;
      } else {
          return '';
      }
    }

    function getPriorityBadge(priorityId) {
      switch (priorityId) {
          case 1:
              return '<span class="badge bg-success">Low</span>';
          case 2:
              return '<span class="badge bg-warning">Medium</span>';
          case 3:
              return '<span class="badge bg-danger">High</span>';
          default:
              return '';
      }
    }

    function getActionButton(ticket) {
      if (authUserHasPermission('ticket-show')) {
          return `<a href="${route('admin.ticket.show', ticket.id)}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>`;
      } else {
          return '';
      }
    }

    function authUserHasPermission(permission) {
      return true;
    }
  });
</script>

<script>
  $(document).ready(function () {
    $('#category').change(function () {
      var categoryId = $(this).val();
      var inputLocation = $(this).find(':selected').data('input-location');
      var inputFile = $(this).find(':selected').data('input-file');
      var inputNumberPlate = $(this).find(':selected').data('input-number-plate');
      var inputDriverCode = $(this).find(':selected').data('input-driver-code');
      var inputRangeTime = $(this).find(':selected').data('input-range-time');
      $('#rangetime').val(inputRangeTime);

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
          $('#rangetime').val(inputRangeTime);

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
          }

          if (inputFile == 1) {
              $('#inputFileContainer').show();
          } else {
              $('#inputFileContainer').hide();
              $('#inputFileContainer input').val('');
              $('#existingFileInput').hide();
          }

          if (inputNumberPlate == 1) {
              $('#inputNumberPlateContainer').show();
          } else {
              $('#inputNumberPlateContainer').hide();
          }

          if (inputDriverCode == 1) {
              $('#inputDriverCodeContainer').show();
          } else {
              $('#inputDriverCodeContainer').hide();
          }

          if (inputRangeTime) {
              $('#inputRangeTimeContainer').show();
              $('#inputRangeTimeContainer input, #inputRangeTimeContainer select, #inputRangeTimeContainer textarea').prop('required', true);
              $('#rangetime').val(inputRangeTime);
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
  function checkInputs() {
    const phoneNumber = document.querySelector('input[name="phone_number"]').value;
    const email = document.querySelector('input[name="email"]').value;
    const name = document.querySelector('input[name="name"]').value;
    const gender = document.querySelector('select[name="gender"]').value;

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
                    checkInputs();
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
                    checkInputs();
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
          checkInputs();
        }
    });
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

      initMap();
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
          $("#hang-up-button").attr('disabled', true);
          $("#submitTicketButton").attr('disabled', false);
          $("#textStatPhone").remove();
          $("#hold").prop('disabled', true);
        //   $("#transfer").hide();
          $("#doCallTrans").hide();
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
        //   startTimer();
          // $("#redial").hide();
        //   $("#hang-up-button").attr('disabled', false);
        }
      });

      // Add click event handler for the "Hold" button
    let urlPhoneAjax = '';
    if (window.location.href.indexOf("operator.par.co.id") > -1) {
        urlPhoneAjax = "{{ env('APP_URL_LOCAL_PATRA')}}"
    }else{
        urlPhoneAjax = "{{ env('APP_URL_LOCALIP_PATRA')}}"
    }
      $("#hold").click(function() {
        if ($("#status").text() === "Active") {
          $("#status").text("Hold").removeClass("btn-success").addClass("btn-warning");
          $("#hold").html('<i class="fa-solid fa-phone-volume"></i> Unhold').removeClass("btn-warning").addClass("btn-success");
          $(document).find("#doCallTrans").attr('disabled', false);
          $.ajax({
            url: urlPhoneAjax + "/api/v2/park/"+ extNow,
            type: 'GET',
            data: {},
            success: function (response) {
            },
            error: function (error) {
                alert('Terjadi Kesalahan')
            }
          });
        } else if ($("#status").text() === "Hold") {
          let phoneNo = $(document).find('input[name="phone_number"]').val();
          let phoneNoClear = phoneNo.replace('+','')
          $("#status").text("Active").removeClass("btn-warning").addClass("btn-success");
          $("#hold").html('<i class="fa-solid fa-phone-volume"></i> Hold').removeClass("btn-success").addClass("btn-warning");
          $(document).find("#doCallTrans").attr('disabled', true);
          $.ajax({
            url: urlPhoneAjax + "/api/v2/unparkv2/"+ extNow +"/" +phoneNoClear,
            type: 'GET',
            data: {},
            success: function (response) {
                // $(document).find("#transfer").attr('disabled', false);
            },
            error: function (error) {
                alert('Terjadi Kesalahan')
            }
          });
        }
      });
    });

    $('#doCallTrans').click(function() {
        $('#dialLabel').text('Make Call')
        $(document).find('#dialPadNumberModal').find('.triggerNextCall').attr('id', 'makePhoneCall')
    })

    $('#transfer').click(function() {
        $('#dialLabel').text('Do Transfer')
        $(document).find('#dialPadNumberModal').find('.triggerNextCall').attr('id', 'transCall')

    })

    $(document).on( "click", "#transCall", function() {
        // $(document).find('#hang-up-button').trigger('click')
        $(document).find('#hang-up-button').attr('data-normal', 2)
        // alert('here')
        transferCalling($(document).find('#inputPhoneNumber').val())
    })

    $(document).on( "click", "#makePhoneCall", function() {
        makePhoneCall($(document).find('#inputPhoneNumber').val(), "makecallv2")
        $('#callingModal').modal('show');
        startTime = new Date();
        function updateCallingTimev2() {
            let currentTime = new Date();

            let elapsedTime = new Date(currentTime - startTime);

            let formattedTime =
            ('0' + elapsedTime.getUTCHours()).slice(-2) + ':' +
            ('0' + elapsedTime.getUTCMinutes()).slice(-2) + ':' +
            ('0' + elapsedTime.getUTCSeconds()).slice(-2);

            document.getElementById('callingModal').querySelector('#callingTime').innerText = formattedTime;

            setTimeout(updateCallingTimev2, 1000);
        }
        updateCallingTime();
    })

  </script>
  @include('admin.templates.scripts.calls')
  @include('admin.templates.scripts.pushers')
@endpush
