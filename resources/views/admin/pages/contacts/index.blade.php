@extends('admin.templates.pages2')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Contacts</h4>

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
            <th class="text-center">Name</th>
            <th class="text-center">Phone Number</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($contacts as $contact)
            <tr>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $contact->name }}</td>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $contact->phone_number }}</td>
              <td>
                <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#callHistoriesModal{{ $contact->id }}"><i class="fa-solid fa-clock-rotate-left"></i></button>
                <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#ticketHistoriesModal{{ $contact->id }}"><i class="fa-solid fa-tag"></i></button>
              </td>
            </tr>
          @endforeach
        </tbody>
    </table>
    </div>
  </div>
</div>

@foreach($contacts as $contact)
<div class="modal fade" id="callHistoriesModal{{ $contact->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Agents Busy</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr class="text-center">
                <th>Caller</th>
                <th>Operator ID</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody id="tbodyAgentBusy">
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
@endforeach

@foreach($contacts as $contact)
<div class="modal fade" id="ticketHistoriesModal{{ $contact->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Agents Busy</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr class="text-center">
                <th>Caller</th>
                <th>Operator ID</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody id="tbodyAgentBusy">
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
@endforeach
@endsection
@push('scripts')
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