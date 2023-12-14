@extends('admin.templates.pages2')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">
    <span class="text-muted fw-light"><a href="{{ route('admin.call.index') }}" class="text-muted">Call</a></span> / Dashboard
    <button type="button" class="btn btn-primary float-end" onclick="openDialPadNumberModal(event);" data-bs-toggle="modal" data-bs-target="#dialPadNumberModal" data-status="makecall"><i class="fa-solid fa-phone"></i> Make Call</button>
  </h4>

  @if(Session::get('success'))
    <div class="alert alert-primary" role="alert">
      {{ Session::get('success') }}
    </div>
  @endif

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card mb-4">
    <h5 class="card-header pb-0">Calls Status</h5>
    <div class="text-nowrap p-4">
      <table class="table" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Phone Number</th>
            <th>Entry Time</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="incomingCalls"></tbody>
      </table>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card h-100 mb-3">
        <div class="card-header pb-0">
          <h5 class="mb-2 me-2">Call Statistics</h5>
          <p class="small text-muted">This includes details such as the number of calls made or received, call duration, and frequency of communication.</p>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="row g-3">
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#waiting">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-phone-volume"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Waiting</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="waitingCallStatistics">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#answered">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-success rounded"><i class="fa-solid fa-phone"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Answered</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="answeredCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#abandoned">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-volume-xmark"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Abandoned</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="abandonedCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <a href="{{ route('admin.call.history.index') }}">
                      <div class="avatar flex-shrink-0 mb-1">
                        <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-solid fa-tag"></i></span>
                      </div>
                    </a>
                    <small class="fw-semibold d-block mb-1">Total</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="totalCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#callback">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-info rounded"><i class="fa-solid fa-rotate-left"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Callback</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="callbackCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#agentsBusy">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-info rounded"><i class="fas fa-user"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Agents Busy</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="agentBusyCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#outbound">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-arrow-up"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Outbound Call</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="outboundCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-regular fa-clock"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">AVG Talk Time</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="avgTalkTimeCallStatistics"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">AVG Waiting Time</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="waitingTimeCallStatistics"></h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card h-100">
        <div class="card-header pb-0">
          <div class="d-flex justify-content-between mb-4">
            <h5 class="mb-2 me-2">Call Histories</h5>
            <a href="{{ route('admin.call.history.index') }}" class="btn btn-sm btn-dark">All History <i class="fa fa-arrow-right"></i></a>
          </div>
          <p class="small text-muted">This includes details such as the date, time, and duration of calls, along with contact information for the parties involved.</p>
        </div>
        <div class="card-body p-3 pt-0">
          <div class="table-responsive text-nowrap">
            <table class="table row-border" style="width: 100%;">
              <thead>
                <tr>
                  <th class="text-center">Status</th>
                  <th class="text-center">From Number</th>
                  <th class="text-center">To Number</th>
                  <th class="text-center">Entry Time</th>
                  <th class="text-center">Actions</th>
                </tr>
              </thead>
              <tbody id="callHistory"></tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- waiting --}}
<div class="modal fade" id="waiting" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Waiting</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="waitingCallStatisticHistories">
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- answered --}}
<div class="modal fade" id="answered" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Answered</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="answeredCallStatisticHistories">
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- abandoned --}}
<div class="modal fade" id="abandoned" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Abandoned</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="abandonedCallStatisticHistories">
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- callback --}}
<div class="modal fade" id="callback" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Callback</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="callbackCallStatisticHistories"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- agents busy --}}
<div class="modal fade" id="agentsBusy" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Agents Busy</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Name</th>
                <th class="text-center">Email</th>
                <th class="text-center">Extension</th>
              </tr>
            </thead>
            <tbody id="agentBusyCallStatisticHistories"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- outbound call --}}
<div class="modal fade" id="outbound" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h1 class="modal-title fs-5" id="exampleModalLabel">Outbound Call</h1>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <div class="table-responsive text-nowrap">
            <table class="table">
              <thead>
                <tr>
                  <th class="text-center">Status</th>
                  <th class="text-center">To Number</th>
                  <th class="text-center">From Number</th>
                  <th class="text-center">Incoming Date</th>
                </tr>
              </thead>
              <tbody id="outboundCallStatisticHistories"></tbody>
            </table>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        </div>
      </div>
    </div>
  </div>

<div class="modal fade" id="dialPadNumberModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Dial Pad Number</h1>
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
              <button type="button" class="btn btn-outline-dark" id="dialPhoneButton" data-id="" style="width: 30%; height: 50px;"><i class="fa-solid fa-phone"></i></button>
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
            <button type="button" class="btn btn-primary" onclick="openDialPadNumberModal(event);" data-status="transfer"><i class="fa-solid fa-share"></i></button>
            <button type="button" class="btn btn-danger" onclick="hangupCalling();"><i class="fa-solid fa-phone"></i></button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="addNewContactModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="{{ route('admin.call.history.add-new-contact') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add New Contact</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="col mb-3">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" name="name" placeholder="Name">
        </div>
        <div class="col">
          <label class="form-label">Phone Number</label>
          <input readonly type="text" class="form-control" name="phone_number" id="modalPhoneNumber" placeholder="Phone Number">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>
@endsection
@push('scripts')
  @include('admin.templates.scripts.calls')
  @include('admin.templates.scripts.components')
  @include('admin.templates.scripts.pushers')
@endpush
