@extends('admin.templates.pages2')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="fw-bold py-3 mb-4">Contacts
      <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#createContactModal"><i class="fa-solid fa-plus"></i> Add Contact</button>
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

  <div class="card">
    <div class="text-nowrap p-4">
      <table class="table row-border datatable" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Name</th>
            <th>Phone Number</th>
            <th>Created At</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contacts as $contact)
            @php
              $user = \App\Models\User::where('extension', $contact->phone_number)->first();
            @endphp
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">
                @if ($user)
                  {{ $user->name }}
                @else
                  {{ $contact->name }}
                @endif
              </td>
              <td class="text-truncate" style="max-width: 300px;">{{ $contact->phone_number }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($contact->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">
                <button type="button" class="btn btn-sm btn-icon btn-warning" data-bs-toggle="modal" data-bs-target="#editContactModal{{ $contact->id }}"><i class="fa-solid fa-pen"></i></button>
                <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#callHistoriesModal{{ $contact->id }}" data-phone-number="{{ $contact->phone_number }}"><i class="fa-solid fa-clock-rotate-left"></i></button>
                <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#ticketHistoriesModal{{ $contact->id }}" data-phone-number="{{ $contact->phone_number }}"><i class="fa-solid fa-tag"></i></button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="modal fade" id="createContactModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="{{ route('admin.call.history.add-new-contact') }}" method="POST" class="modal-content">
      @csrf
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Contact</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="col mb-3">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" name="name" placeholder="Name">
        </div>
        <div class="col">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control phoneNumber" name="phone_number" placeholder="Phone Number">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>

@foreach($contacts as $contact)
<div class="modal fade" id="editContactModal{{ $contact->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <form action="{{ route('admin.call.history.edit-contact', $contact->id) }}" method="POST" class="modal-content">
      @csrf
      @method('PUT')
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Contact</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="col mb-3">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" name="name" placeholder="Name" value="{{ $contact->name }}">
        </div>
        <div class="col">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control phoneNumber" name="phone_number" placeholder="Phone Number" value="{{ $contact->phone_number }}">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary">Submit</button>
      </div>
    </form>
  </div>
</div>
@endforeach

@foreach($contacts as $contact)
<div class="modal fade" id="callHistoriesModal{{ $contact->id }}" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Call Histories</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table row-border hover compact datatable" style="width: 100%;">
            <thead>
              <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Entry Time</th>
                <th class="text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              @php
                $phoneNumber = $contact->phone_number;
                $filteredCallHistories = $callHistoriesModalData->filter(function ($callHistory) use ($phoneNumber) {
                    return $callHistory->to_number === $phoneNumber || $callHistory->from_number === $phoneNumber;
                });
              @endphp
              @foreach($filteredCallHistories as $callHistory)
                @php
                  $contactPersonTo = \App\Models\ContactPerson::where('phone_number', $callHistory->to_number)->first();
                  $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', $callHistory->from_number)->first();
                  $userTo = \App\Models\User::where('extension', $callHistory->to_number)->first();
                  $userFrom = \App\Models\User::where('extension', $callHistory->from_number)->first();
                @endphp
                <tr>
                  <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                    @if($callHistory->status == 'incoming')
                      <span class="badge bg-success"><i class="fa-solid fa-arrow-down"></i></span>
                    @elseif($callHistory->status == 'makecall')
                      @if($callHistory->ref_id)
                        <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>
                      @else
                        <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
                      @endif
                    @elseif($callHistory->status == 'transfer')
                        <span class="badge bg-primary"><i class="fa-solid fa-shuffle"></i></span>
                    @endif
                  </td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                    @if(!$contactPersonTo)
                      {{ $callHistory->to_number }}
                    @else
                    <div class="lh-sm">
                      <div>
                        @if ($userTo)
                            {{ $userTo->name }}
                        @else
                            {{ $contactPersonTo->name }}
                        @endif
                      </div>
                      <div class="small text-muted">{{ $callHistory->to_number }}</div>
                    </div>
                    @endif
                  </td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                    @if(!$contactPersonFrom)
                      {{ $callHistory->from_number }}
                    @else
                    <div class="lh-sm">
                      <div>
                        @if ($userFrom)
                            {{ $userFrom->name }}
                        @else
                            {{ $contactPersonFrom->name }}
                        @endif
                      </div>
                      <div class="small text-muted">{{ $callHistory->from_number }}</div>
                    </div>
                    @endif
                  </td>
                  <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
                  <td class="text-truncate text-center" style="max-width: 300px;">
                    <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->from_number }}')"><i class="fa-solid fa-phone"></i></button>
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
@endforeach

@foreach($contacts as $contact)
<div class="modal fade" id="ticketHistoriesModal{{ $contact->id }}" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Ticket</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive">
          <table class="table row-border hover compact datatable" style="width: 100%;">
            <thead>
              <tr>
                <th>No.</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Type</th>
                <th>Category</th>
                <th>Ticket Code</th>
                <th>Subject</th>
                <th>Target time</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @php
                  $phoneNumber = $contact->phone_number;
                  $filteredTicketHistories = $ticketHistoriesModalData->filter(function ($ticket) use ($phoneNumber) {
                      return $ticket->pemohon && $ticket->pemohon->phone_number === $phoneNumber;
                  });
              @endphp
              @foreach($filteredTicketHistories  as $ticket)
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
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
@endforeach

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
            <input class="text-center form-control-lg mb-3" style="width: 100%;" id="inputPhoneNumber" autocomplete="off">
            <div class="btn-group">
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('1');">1</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('2');">2</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('3');">3</button>
            </div>
            <div class="btn-group">
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('4');">4</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('5');">5</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('6');">6</button>
            </div>
            <div class="btn-group">
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('7');">7</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('8');">8</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('9');">9</button>
            </div>
            <div class="btn-group">
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="removeLastDigit();"><i class="fa-solid fa-xmark"></i></button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('0');">0</button>
              <button type="button" class="btn btn-success" id="dialPhoneButton" style="width: 30%; height: 50px;"><i class="fa-solid fa-phone"></i></button>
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
@endsection
@push('scripts')
@include('admin.templates.scripts.calls')
@include('admin.templates.scripts.components')
@include('admin.templates.scripts.pushers')
<script>
  var pusher = new Pusher("f0f69c0d22ba85c93f21", {
    cluster: "ap1",
  });

  $(document).ready(function() {
      $.ajax({
          url: "{{ env("APP_URL_LOCAL_PATRA") }}/api/v2/dashboard",
          type: 'GET',
          success: function(response) {
            console.log(response);
            $('#totalTicket').text(response.data.total_ticket);
            $('#ticketActive').text(response.data.ticket.total);
            $('#callActive').text(response.data.ticket_call.total);
            $('#omniActive').text(response.data.ticket_omni.total);
            $('#open').text(response.data.ticket.status.open);
            $('#forwarding').text(response.data.ticket.status.forwarding);
            $('#process').text(response.data.ticket.status.process);
            $('#done').text(response.data.ticket.status.done);
            $('#closed').text(response.data.ticket.status.closed);
            $('#reopen').text(response.data.ticket.status.reopen);
            $('#waitingCall').text(response.data.call.status.waiting);
            $('#answeredCall').text(response.data.call.status.answered);
            $('#abandonedCall').text(response.data.call.status.abandoned);
            $('#totalCall').text(response.data.call.total);
            $('#callBlocksCall').text(response.data.call.status.call_back);
            $('#agentBusyCall').text(response.data.call.status.agent_busy);
            $('#avgTalkTimeCall').text(response.data.call.status.avg_talk_time);
            $('#waitingTimeCall').text(response.data.call.status.waiting_time);
            $('#outboundCallCall').text(response.data.call.status.outbound_call);

            /* -------------------------------------------------------------------------- */
            /*                               call histories                               */
            /* -------------------------------------------------------------------------- */
            $('#listCall').empty();
            var maxDisplayedItems = 10;

            $(document).ready(function() {
              response.data.call.data.slice(0, maxDisplayedItems).forEach(function(call) {
                  var createdAtDate = new Date(call.created_at);
                  var formattedDate = formatDate(createdAtDate);
                  var userExtension = '{{ auth()->user()->extension }}';

                  var row = `<tr>
                      <td>${call.to_dn}</td>
                      <td>${call.from_dn}</td>
                      <td><button type="button" class="btn btn-danger" onclick="makePhoneCallv2('${userExtension}', '${call.to_dn}');"><i class="fa-solid fa-phone"></i></button></td>
                      <td>${formattedDate}</td>
                  </tr>`;

                  $('#listCall').append(row);
              });

              window.makePhoneCallv2 = function(userExtension, toNumber) {
                  $.ajax({
                      url: '{{ env('APP_URL_LOCAL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + toNumber + '/soft',
                      type: 'GET',
                      success: function(data) {
                          console.log(data);
                      },
                      error: function(error) {
                          console.error(error);
                      }
                  });
              };
          });

            function formatDate(date) {
                var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                var day = date.getDate();
                var month = months[date.getMonth()];
                var year = date.getFullYear();
                var hours = ('0' + date.getHours()).slice(-2);
                var minutes = ('0' + date.getMinutes()).slice(-2);
                var seconds = ('0' + date.getSeconds()).slice(-2);

                var formattedDate = day + ' ' + month + ' ' + year + ' ' + hours + ':' + minutes + ':' + seconds;

                return formattedDate;
            }
          },
          error: function(error) {
            console.log(error);
          }
      });
  });
</script>
@endpush
