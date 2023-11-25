@extends('admin.templates.pages2')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Call History</h4>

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
      <table class="table row-border hover compact datatable" style="width: 100%;">
        <thead>
          <tr>
            <th class="text-center">No.</th>
            <th class="text-center">To Number</th>
            <th class="text-center">From Number</th>
            <th class="text-center">Status</th>
            <th class="text-center">Incoming Date</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($callHistories as $callHistory)
            <tr>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $callHistory->to_number }}</td>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $callHistory->from_number }}</td>
              <td class="text-truncate text-center" style="max-width: 300px;">
                @if($callHistory->status == 'incoming')
                  <i class="fa-solid fa-arrow-down text-success"></i>
                @elseif($callHistory->status == 'makecall')
                  <i class="fa-solid fa-arrow-up text-danger"></i>
                @elseif($callHistory->status == 'transfer')
                  <i class="fa-solid fa-shuffle text-primary"></i>
                @endif
              </td>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              <td>
                @php
                    $contactPerson = \App\Models\ContactPerson::where('phone_number', $callHistory->to_number)->first();
                @endphp
                @if(!$contactPerson)
                  <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#addNewContactModal{{ $callHistory->id }}"><i class="fa-solid fa-user-plus"></i></button>
                @endif
                <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->from_number }}')"><i class="fa-solid fa-phone"></i></button>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

@foreach($callHistories as $callHistory)
<div class="modal fade" id="addNewContactModal{{ $callHistory->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
          <input type="number" class="form-control" name="phone_number" value="{{ $callHistory->to_number }}" placeholder="Phone Number">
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

{{-- calling --}}
<div class="modal fade" id="callingModal" data-bs-backdrop="static" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-sm">
    <div class="modal-content">
      <div class="modal-body">
        <div class="h-100 d-flex flex-column justify-content-between gap-3">
          <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto" height="100" width="100" id="uploadedAvatar">
          <h4 class="mb-0 text-center" id="callingNumber"></h4>
          <div class="mb-0 text-center text-danger" id="callingTime">00:00:00</div>
          <div class="text-center">
            <a href="" class="btn btn-primary" onclick="transferCalling();"><i class="fa-solid fa-share"></i></a>
            <a href="" class="btn btn-danger" onclick="hangupCalling();"><i class="fa-solid fa-phone"></i></a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
{{-- calling --}}
<script>
  function showCallingModal(callingNumber) {
    document.getElementById('callingNumber').innerText = callingNumber;
    var userExtension = '{{ auth()->user()->extension }}';
    let token   = $("meta[name='csrf-token']").attr("content");

    $('#callingModal').modal('show');

    $.ajax({
      url: '{{ env('APP_URL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + phoneNumber + '/soft',
      type: 'GET',
      success: function (data) {
          console.log(data);
      },
      error: function (error) {
          console.error(error);
      }
    });

    var formData = new FormData();
    formData.append('phoneNumber', callingNumber);
    formData.append('userExtension', userExtension);
    formData.append('status', token);
    formData.append('_token', token);

    fetch('{{ route("admin.make.call") }}', {
      method: 'POST',
      body: formData,
      headers: {
        'X-CSRF-TOKEN': token,
      },
    })
    .then(response => response.json())
    .then(data => {
      console.log(data);
    })
    .catch(error => {
      console.error(error);
    });

    startTime = new Date();
    updateCallingTime();
  }

  function updateCallingTime() {
    var currentTime = new Date();

    var elapsedTime = new Date(currentTime - startTime);

    var formattedTime =
      ('0' + elapsedTime.getUTCHours()).slice(-2) + ':' +
      ('0' + elapsedTime.getUTCMinutes()).slice(-2) + ':' +
      ('0' + elapsedTime.getUTCSeconds()).slice(-2);

    document.getElementById('callingModal').querySelector('#callingTime').innerText = formattedTime;

    setTimeout(updateCallingTime, 1000);
  }
</script>

<script>
  var pusher = new Pusher("f0f69c0d22ba85c93f21", {
    cluster: "ap1",
  });

  $(document).ready(function() {
      $.ajax({
          url: "{{ env("APP_URL_PATRA") }}/api/v2/dashboard",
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
                      <td><button type="button" class="btn btn-danger" onclick="makePhoneCall('${userExtension}', '${call.to_dn}');"><i class="fa-solid fa-phone"></i></button></td>
                      <td>${formattedDate}</td>
                  </tr>`;

                  $('#listCall').append(row);
              });

              window.makePhoneCall = function(userExtension, toNumber) {
                  $.ajax({
                      url: '{{ env('APP_URL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + toNumber + '/soft',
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