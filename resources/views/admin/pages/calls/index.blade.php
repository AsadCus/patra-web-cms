@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket Call/</span> Call</h4>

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
    <h5 class="card-header pb-0">Incoming Calls</h5>
    <div class="text-nowrap p-4">
      <table class="table" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Phone Number</th>
            <th>Tanggal Jam Masuk Telepon</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="incomingCalls">
        </tbody>
      </table>
    </div>
  </div>

  <div class="row g-3">
    <div class="col-md-6">
      <div class="card h-100 mb-3">
        <div class="card-header pb-0">
          <div class="card-title mb-0">
            <h5 class="m-0 me-2">Call</h5>
          </div>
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
                    <h6 class="card-title m-0 mb-1 fw-bold" id="waitingCall"></h6>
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
                    <h6 class="card-title m-0 mb-1 fw-bold" id="answeredCall"></h6>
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
                    <h6 class="card-title m-0 mb-1 fw-bold" id="abandonedCall"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#total">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fas fa-arrow-up"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Total</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="totalCall"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#callback">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-share"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Callback</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="callBlocksCall"></h6>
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
                    <h6 class="card-title m-0 mb-1 fw-bold" id="agentBusyCall"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#outboundCall">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-regular fa-clock"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Outbound Call</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="outboundCallCall"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#avgTalkTime">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-regular fa-clock"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">AVG Talk Time</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="avgTalkTimeCall"></h6>
                  </div>
                </div>
              </div>
              <div class="col-md-4">
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#waitingTime">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Waiting Time</small>
                    <h6 class="card-title m-0 mb-1 fw-bold" id="waitingTimeCall"></h6>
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
        <h5 class="card-header">Call History</h5>
        <div class="card-body p-3 pt-0">
          <div class="table-responsive text-nowrap">
            <table class="table">
              <thead>
                <tr class="text-center">
                  <th>Caller</th>
                  <th>Operator ID</th>
                  <th>Created At</th>
                </tr>
              </thead>
              <tbody id="listCall">
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
    const extN = "{{auth()->user()->extension ?? ''}}"
    $(document).ready(function() {
      var pusher = new Pusher('{{env("PUSHER_APP_KEY")}}', {
          cluster: '{{env("PUSHER_APP_CLUSTER")}}'
      });
      let arr = [];
      let x = 0

      var channel = pusher.subscribe('incoming-call');
      console.log(channel);
      channel.bind('incoming-call-event', function (data) {
        console.log(data);
          $.each(data.message, function (i, val) {
              if ($.inArray(val.from_number, arr) == -1 && val.from_number != extN) {
                  arr[x] = val.from_number;
                  x++;

                  if (val.call_type_text == 'Connected') {
                      $('#incomingCalls').append(
                        `<tr data-time="${moment().format('d MMM Y H:m:s')}">
                          <td>${x}</td>
                          <td>${val.from_number}</td>
                          <td>${moment().format('d MMM Y H:m:s')}</td>
                          <td><label class="badge badge-xs bg-danger"><i class="fas fa-refresh"></i> Waiting</label></td>
                          <td>
                            <a href="call/create/${val.from_number}" class="btn btn-sm btn-success"><i class="fa-solid fa-phone"></i> Accept</a>
                          </td>
                          </tr>
                        `);
                  }else if(val.call_type_text == 'Dialing'){
                    $('#incomingCalls').append(
                        `<tr data-time="${moment().format('d MMM Y H:m:s')}">
                          <td>${x}</td>
                          <td>${val.from_number}</td>
                          <td>${moment().format('d MMM Y H:m:s')}</td>
                          <td><label class="badge badge-xs bg-danger"><i class="fas fa-refresh"></i> Waiting</label></td>
                          <td>
                            <a href="call/create/${val.from_number}" class="btn btn-sm btn-success"><i class="fa-solid fa-phone"></i> Accept</a>
                          </td>
                          </tr>
                        `);
                  }else{
                    $('#incomingCalls').append(
                        `<tr data-time="${moment().format('d MMM Y H:m:s')}">
                          <td>${x}</td>
                          <td>${val.from_number}</td>
                          <td>${moment().format('d MMM Y H:m:s')}</td>
                          <td></td>
                          <td>
                          </td>
                          </tr>
                        `);
                  }
              }
          });
      });

    });
    function deleteCall() {

        console.log(moment().add(5, 'seconds').format('d MMM Y H:m:s'))
        $(document).find("#incomingCalls tr").each(function() {
            let nowtime = $(this).attr('data-time')
            console.log('testing' + nowtime)

        if (nowtime == moment().subtract(35, 'seconds').format('d MMM Y H:m:s'))
          $(this).remove()
      });
    }
    setInterval(deleteCall, 1000);
</script>
@endpush
