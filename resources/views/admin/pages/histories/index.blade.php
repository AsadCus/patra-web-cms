@extends('admin.templates.pages2')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.call.index') }}" class="text-muted">Call</a></span> / History</h4>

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

  <div class="card">
    <div class="text-nowrap p-4">
      <div class="float-end">
        <form action="" method="GET" id="searchForm">
          <input type="text" class="form-control" name="search" id="searchInput" placeholder="Search">
        </form>
      </div>
      <div id="filteredData">

          <table class="table row-border hover compact mb-3" style="width: 100%;">
            <thead>
              <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Status</th>
                <th class="text-center">From Number</th>
                <th class="text-center">To Number</th>
                <th class="text-center">Incoming Date</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($callHistories as $callHistory)
                @php
                    $contactPersonTo = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn)))->first();
                    $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', $callHistory->from_no))->first();
                    $userTo = \App\Models\User::where('extension', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn)))->first();
                    $userFrom = \App\Models\User::where('extension', str_replace('Ext.', '', $callHistory->from_no))->first();
                @endphp
                <tr>
                  <td class="text-truncate text-center" style="max-width: 300px;">{{ $callHistories->firstItem() + $loop->index }}</td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                      {{-- @if($callHistory->answered_time != null)
                          <span class="badge bg-success"><i class="fa-solid fa-arrow-down"></i></span>
                      @endif

                      @if(strpos($callHistory->from_no, 'Ext.') !== false && $callHistory->answered_time == null)
                          <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
                      @endif

                      @if($callHistory->reason == 'Failed' or $callHistory->reason == 'Failed_Cancelled' && $callHistory->answered_time == null)
                          <span class="badge bg-warning"><i class="fa-solid fa-times"></i></span>
                      @endif --}}

                    @if(($callHistory->final_dn == "7001" || $callHistory->final_dn == "7002" || $callHistory->final_dn == "8000" || $callHistory->final_dn == "" || $callHistory->final_dn == null) && $callHistory->final_dispname == '')
                      <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>

                    @elseif($callHistory->from_dn == 'QCB')
                        <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>

                    @elseif($callHistory->time_answered != null && $callHistory->final_dn != "7001" && $callHistory->final_dn != "7002" && $callHistory->final_dn != "8004" && $callHistory->final_dn != "8005" && $callHistory->final_dn != "" && $callHistory->final_dn != null)
                        <span class="badge bg-success"><i class="fa-solid fa-phone"></i></span>

                    @elseif(!strpos($callHistory->from_no, 'Ext.') == 0)
                        <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
                    @else
                        <span class="badge bg-danger"><i class="fa-solid fa-volume-xmark"></i></span>
                    @endif

                  </td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                      @if(!$contactPersonFrom)
                          {{ str_replace('Ext.', '', $callHistory->from_no) }}
                      @else
                          <div class="lh-sm">
                              <div>
                                  @if ($userFrom)
                                      {{ $userFrom->name }}
                                  @else
                                      {{ $contactPersonFrom->name }}
                                  @endif
                              </div>
                              <div class="small text-muted">{{ str_replace('Ext.', '', $callHistory->from_no) }}</div>
                          </div>
                      @endif
                  </td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                      @if(!$contactPersonTo)
                      {{ str_replace('Ext.', '', $callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn) }}
                      @else
                      <div class="lh-sm">
                          <div>
                              @if ($userTo)
                                  {{ $userTo->name }}
                              @else
                                  {{ $contactPersonTo->name }}
                              @endif
                          </div>
                          <div class="small text-muted">{{ str_replace('Ext.', '', $callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn) }}</div>
                      </div>
                      @endif
                  </td>
                  <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                  @if(!$contactPersonFrom)
                      <button type="button" class="btn btn-sm btn-icon btn-primary" id="addContactButton" data-bs-toggle="modal" data-bs-target="#addNewContactModal" onclick="updateModalPhoneNumber('{{ $callHistory->from_no }}')"><i class="fa-solid fa-user-plus"></i></button>
                  @endif
                      <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ str_replace('Ext.', '', $callHistory->from_no) }}', {{ $callHistory->id }})"><i class="fa-solid fa-phone"></i></button>
                  </td>
                </tr>
              @endforeach

            </tbody>
          </table>
          <div class="float-end">
              {{ $callHistories->links('pagination::bootstrap-4') }}
          </div>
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
              <button type="button" class="btn btn-outline-dark" id="dialPhoneButton" style="width: 30%; height: 50px;"><i class="fa-solid fa-phone"></i></button>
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
            <button type="button" class="btn btn-danger hangupCalling" onclick="hangupCalling();"><i class="fa-solid fa-phone"></i></button>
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
<script>
  function search() {
      var query = document.getElementById('searchInput').value;

      $.ajax({
          url: "{{ route('admin.call.history.search') }}",
          type: "GET",
          data: { search: query },
          success: function(response) {
              $('#filteredData').html(response);
          },
          error: function(xhr) {
              console.log(xhr.responseText);
          }
      });
  }

  $(document).ready(function() {
      $('#searchInput').on('keyup', function() {
          search();
      });
  });
</script>
  @include('admin.templates.scripts.calls')
  @include('admin.templates.scripts.components')
  @include('admin.templates.scripts.pushers')
@endpush
