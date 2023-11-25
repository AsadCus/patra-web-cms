@extends('admin.templates.pages2')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
  @include('admin.templates.plugins.jquery-ui')
@endpush
@push('styles')
  <style>
    .dial-pad {
      text-align: center;
    }
    .input-display {
      width: 100%;
      margin-bottom: 10px;
      padding: 10px;
      font-size: 18px;
    }
    .number-btn {
      width: 33.33%;
      padding: 10px;
      font-size: 18px;
    }
  </style>
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Call Management
    <button type="button" class="btn btn-primary float-end" data-bs-toggle="modal" data-bs-target="#dialPadNumberModal"><i class="fa-solid fa-phone"></i> Make Call</button>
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
          {{-- <tr>
            <td>1</td>
            <td>081290573256</td>
            <td>21 11 2023</td>
            <td>Ringing</td>
            <td><a href="{{ route('admin.ticket.create', ['ticket_type' => 'call', 'phone_number' => '081290573256']) }}" class="btn btn-success">Accept</button></td>
          </tr> --}}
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
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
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
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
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
                <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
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
        <h5 class="card-header">Call Histories</h5>
        <div class="card-body p-3 pt-0">
          <div class="table-responsive text-nowrap">
            <table class="table">
              <thead>
                <tr class="text-center">
                  <th>Caller</th>
                  <th>Operator</th>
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

{{-- waiting --}}
<div class="modal fade" id="waiting" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <tr class="text-center">
                <th>Caller</th>
                <th>Operator ID</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody id="tbodyWaiting">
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
<div class="modal fade" id="answered" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <tr class="text-center">
                <th>Caller</th>
                <th>Operator ID</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody id="tbodyAnswered">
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
<div class="modal fade" id="abandoned" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <tr class="text-center">
                <th>Caller</th>
                <th>Operator ID</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody id="tbodyAbandoned">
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
<div class="modal fade" id="callback" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Callback</h1>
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
            <tbody id="tbodyCallback">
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

{{-- agents busy --}}
<div class="modal fade" id="agentsBusy" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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

{{-- outbound call --}}
<div class="modal fade" id="outboundCall" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
              <tr class="text-center">
                <th>Caller</th>
                <th>Operator ID</th>
                <th>Created At</th>
              </tr>
            </thead>
            <tbody id="tbodyOutboundCall">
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
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('*');">*</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('0');">0</button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="appendToInput('#');">#</button>
            </div>
            <div class="btn-group">
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="clearAllInput();"><i class="fa-solid fa-rotate"></i></button>
              <button type="button" class="btn btn-outline-secondary" style="width: 30%; height: 50px;" onclick="removeLastDigit();"><i class="fa-solid fa-xmark"></i></button>
              <button type="button" class="btn btn-success" style="width: 30%; height: 50px;" onclick="makePhoneCall(document.getElementById('inputPhoneNumber').value);"><i class="fa-solid fa-phone"></i></button>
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
          <h4 class="mb-0 text-center callingNumber"></h4>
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
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.6.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script>
  $(document).ready(function() {
    $("#inputPhoneNumber").autocomplete({
      source: function(request, response) {
        $.ajax({
          url: '/admin/contact/get-contact',
          dataType: 'json',
          data: {
            term: request.term
          },
          success: function(data) {
            response(data);
            console.log(data);
          }
        });
      },
      minLength: 2,
      appendTo: "#dialPadNumberModal",
      zIndex: 99999999999999999999999,
      select: function(event, ui) {
        makePhoneCall(ui.item.value);
      }
    }).data("ui-autocomplete")._renderItem = function(ul, item) {
      return $("<li>")
        .append("<div>" + item.label + "<br>" + item.value + "</div>")
        .appendTo(ul);
    };
  });

  function appendToInput(value) {
    document.getElementById('inputPhoneNumber').value += value;
  }

  function clearAllInput() {
    document.getElementById('inputPhoneNumber').value = '';
  }

  function removeLastDigit() {
    var currentInput = document.getElementById('inputPhoneNumber').value;
    document.getElementById('inputPhoneNumber').value = currentInput.slice(0, -1);
  }

  function makePhoneCall(value) {
    // var phoneNumber = document.getElementById('inputPhoneNumber').value;
    var phoneNumber = value;
    var userExtension = '{{ auth()->user()->extension }}';
    let token   = $("meta[name='csrf-token']").attr("content");
    
    if (phoneNumber.trim() !== '') {
      startTime = new Date();
      $('#dialPadNumberModal').modal('hide');
      $('#callingModal').modal('show');
      document.getElementById('callingModal').querySelector('.callingNumber').innerText = phoneNumber;
      updateCallingTime();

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
      formData.append('phoneNumber', phoneNumber);
      formData.append('userExtension', userExtension);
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
    } else {
      alert('Lorem ipsum dolor sit amet consectetur adipiscing elit dapibus neque')      
    }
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

  function transferCalling(){
  }

  function hangupCalling(){
    $.ajax({
      url: '{{ env('APP_URL_PATRA') }}/api/v2/drop/' + userExtension,
      type: 'GET',
      success: function (data) {
          console.log(data);
      },
      error: function (error) {
          console.error(error);
      }
    });
    
    $('#callingModal').modal('hide');
  }
</script>

<script>
  const extN = "{{auth()->user()->extension ?? ''}}"
  $(document).ready(function() {
    var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
        cluster: "{{env('PUSHER_APP_CLUSTER')}}"
    });

    var channel = pusher.subscribe('incoming-call');
    console.log(channel);
    channel.bind('incoming-call-event', function (data) {
      console.log(data);
        $.each(data.message, function (i, val) {
          if ($.inArray(val.from_number, arr) == -1 && val.from_number != extN) {
              if (val.call_type_text == 'Connected') {
              //   $('#incomingCalls').append(
                  // `<tr data-time="${moment().format('d MMM Y H:m:s')}" id="phone_tr_${val.from_number}">
                  //   <td>${x}</td>
                  //   <td>${val.from_number}</td>
                  //   <td>${moment().format('d MMM Y H:m:s')}</td>
                  //   <td><label class="badge badge-xs bg-danger"><i class="fas fa-refresh"></i> Waiting</label></td>
                  //   <td>
                  //     <a href="ticket/create/?ticket_type=call&phone_number=${val.from_number}" class="btn btn-sm btn-success"><i class="fa-solid fa-phone"></i> Accept</a>
                  //   </td>
                  //   </tr>
                  // `);
              }else if(val.call_type_text == 'Ringing'){
                  $('#incomingCalls').append(
                      `<tr data-time="${moment().format('d MMM Y H:m:s')}" id="phone_tr_${val.from_number}">
                          <td>${x + 1}</td>
                          <td>${val.from_number}</td>
                          <td>${moment().format('d MMM Y H:m:s')}</td>
                          <td><label class="badge badge-xs bg-danger"><i class="fas fa-refresh"></i> Waiting</label></td>
                          <td>
                          <!-- <a href="ticket/create/?ticket_type=call&phone_number=${val.from_number}" class="btn btn-sm btn-success"><i class="fa-solid fa-phone"></i> Accept</a>-->
                          </td>
                          </tr>
                      `);
                      arr[x] = val.from_number;
                      x++;
              }else{
              // $('#incomingCalls').append(
              //     `<tr data-time="${moment().format('d MMM Y H:m:s')}" id="phone_tr_${val.from_number}">
              //       <td>${x}</td>
              //       <td>${val.from_number}</td>
              //       <td>${moment().format('d MMM Y H:m:s')}</td>
              //       <td></td>
              //       <td>
              //       </td>
              //       </tr>
              //     `);
              }
          }
        });
    });
  });

  // console.log(moment().add(5, 'seconds').format('d MMM Y H:m:s'))
  $(document).find("#incomingCalls tr").each(function() {
      let nowtime = $(this).attr('data-time')
      // console.log('testing' + nowtime)

      if (nowtime == moment().subtract(35, 'seconds').format('d MMM Y H:m:s'))
          $(this).remove()
  });

  $(document).find(".incomingCalls").each(function() {
      let nt2 = $(this).attr('data-time')
      // console.log('testing' + nowtime)

      if (nt2 == moment().subtract(35, 'seconds').format('d MMM Y H:m:s'))
          $(this).remove()
  });
</script>

<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
    cluster: "{{env('PUSHER_APP_CLUSTER')}}",
  });

  $(document).ready(function() {
      $.ajax({
          url: "{{ env('APP_URL_PATRA') }}/api/v2/dashboard",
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

            response.data.call.data.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#listCall').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                   waiting                                  */
            /* -------------------------------------------------------------------------- */
            $('#tbodyWaiting').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_waitings.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyWaiting').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                  answered                                  */
            /* -------------------------------------------------------------------------- */
            $('#tbodyAnswered').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_answered.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyAswered').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                  abandoned                                 */
            /* -------------------------------------------------------------------------- */
            $('#tbodyAbandoned').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_abandoned.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyAbandoned').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                  callback                                  */
            /* -------------------------------------------------------------------------- */
            $('#tbodyCallback').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_call_back.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyCallback').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                 agent busy                                 */
            /* -------------------------------------------------------------------------- */
            $('#tbodyAgentBusy').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_agent_busy.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyAgentBusy').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                outbound call                               */
            /* -------------------------------------------------------------------------- */
            $('#tbodyOutbondCall').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_outbound_call.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyOutbondCall').append(row);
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
