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
            @php
              $contactPersonTo = \App\Models\ContactPerson::where('phone_number', $callHistory->to_number)->first();
              $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', $callHistory->from_number)->first();
              $userTo = \App\Models\User::where('extension', $callHistory->to_number)->first();
              $userFrom = \App\Models\User::where('extension', $callHistory->from_number)->first();
            @endphp
            <tr>
              <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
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
                  <div>{{ $callHistory->to_number }}</div>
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
                  <div>{{ $callHistory->from_number }}</div>
                </div>
                @endif
              </td>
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
                @if(!$contactPersonTo)
                  <button type="button" class="btn btn-sm btn-icon btn-primary" id="addContactButton" data-bs-toggle="modal" data-bs-target="#addNewContactModal" data-phone-number="{{ $callHistory->to_number }}"><i class="fa-solid fa-user-plus"></i></button>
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
          <div class="mb-0 text-center text-danger" id="callingTime">00:00:00</div>
          <div class="text-center">
            <button type="button" class="btn btn-primary" onclick="openDialPadNumberModal(event);" data-status="transfer" data-current-number=""><i class="fa-solid fa-share"></i></button>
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
          <input type="number" class="form-control" name="phone_number" id="modalPhoneNumber" placeholder="Phone Number">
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
  let userExtension = '{{ auth()->user()->extension }}';
  let currentNumber = '';
  
  document.addEventListener('DOMContentLoaded', function() {
    var modalPhoneNumberInput = document.getElementById('modalPhoneNumber');
    var addContactButtons = document.querySelectorAll('#addContactButton');

    addContactButtons.forEach(function(button) {
      button.addEventListener('click', function() {
        var phoneNumber = button.getAttribute('data-phone-number');
        modalPhoneNumberInput.value = phoneNumber;
      });
    });
  });

  function appendToInput(value) {
    document.getElementById('inputPhoneNumber').value += value;
  }

  function removeLastDigit() {
    let currentInput = document.getElementById('inputPhoneNumber').value;
    document.getElementById('inputPhoneNumber').value = currentInput.slice(0, -1);
  }

  function openDialPadNumberModal(event) {
    document.getElementById('inputPhoneNumber').value = '';
    let status = event.target.getAttribute('data-status');
    
    if (status === 'makecall') {
      $('#dialPadNumberModal').modal('show');

      document.getElementById('dialPhoneButton').setAttribute('onclick', 'makePhoneCall(document.getElementById(\'inputPhoneNumber\').value);');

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
            var confirmMessage = "Are you sure you want to select " + ui.item.label + "?";
            if (confirm(confirmMessage)) {
              makePhoneCall(ui.item.value);
            }
          },
          open: function() {
            $(".ui-autocomplete").css("max-height", "200px").css("overflow-y", "auto");
          },
          close: function() {
            $(".ui-autocomplete").css("max-height", "none").css("overflow-y", "visible");
          }
        }).data("ui-autocomplete")._renderItem = function(ul, item) {
          return $("<li>")
            .append("<div>" + item.label + "<br>" + item.value + "</div>")
            .appendTo(ul);
        };
      });
    } else if (status === 'transfer') {
      document.getElementById('inputPhoneNumber').value = '';

      $('#dialPadNumberModal').modal('show');
      $('#dialPadNumberModal').css('z-index', 999999);
      $('#callingModal').css('z-index', 99999);
      
      document.getElementById('dialPhoneButton').setAttribute('onclick', 'transferCalling(document.getElementById(\'inputPhoneNumber\').value);');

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
            var confirmMessage = "Are you sure you want to select " + ui.item.label + "?";
            if (confirm(confirmMessage)) {
              transferCalling(ui.item.value);
            }
          },
          open: function() {
            $(".ui-autocomplete").css("max-height", "200px").css("overflow-y", "auto");
          },
          close: function() {
            $(".ui-autocomplete").css("max-height", "none").css("overflow-y", "visible");
          }
        }).data("ui-autocomplete")._renderItem = function(ul, item) {
          return $("<li>")
            .append("<div>" + item.label + "<br>" + item.value + "</div>")
            .appendTo(ul);
        };
      });
    } else {
      document.getElementById('inputPhoneNumber').value = '';
    }
  }

  function makePhoneCall(value) {
    let phoneNumber = value;
    let token   = $("meta[name='csrf-token']").attr("content");
    
    if (phoneNumber.trim() !== '') {
      startTime = new Date();
      $('#dialPadNumberModal').modal('hide');
      $('#callingModal').modal('show');
      document.getElementById('callingModal').querySelector('#callingNumber').innerText = phoneNumber;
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

      let formData = new FormData();
      formData.append('phoneNumber', phoneNumber);
      formData.append('userExtension', userExtension);
      formData.append('status', 'makecall');
      formData.append('_token', token);

      fetch('{{ route("admin.call.make") }}', {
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

  function transferCalling(value){
    document.getElementById('inputPhoneNumber').value = '';
    let token   = $("meta[name='csrf-token']").attr("content");
    let phoneNumber = value;
    $('#dialPadNumberModal').modal('hide');
    $('#callingModal').modal('hide');
    
    if (phoneNumber.trim() !== '') {
      currentNumber = document.getElementById('callingModal').querySelector('#callingNumber').innerText;
      startTime = new Date();
      updateCallingTime();

      $.ajax({
        url: '{{ env('APP_URL_PATRA') }}/api/v2/transfer/' + userExtension + '/' + phoneNumber,
        type: 'GET',
        success: function (data) {
            console.log(data);
        },
        error: function (error) {
            console.error(error);
        }
      });

      let formData = new FormData();
      formData.append('currentNumber', currentNumber);
      formData.append('phoneNumber', phoneNumber);
      formData.append('userExtension', userExtension);
      formData.append('status', 'transfer');
      formData.append('_token', token);

      fetch('{{ route("admin.call.make") }}', {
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

  function showCallingModal(callingNumber, historyId) {
    document.getElementById('callingNumber').innerText = callingNumber;
    let token = $("meta[name='csrf-token']").attr("content");
    $('#callingModal').modal('show');

    $.ajax({
      url: '{{ env('APP_URL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + callingNumber + '/soft',
      type: 'GET',
      success: function (data) {
          console.log(data);
      },
      error: function (error) {
          console.error(error);
      }
    });

    let formData = new FormData();
    formData.append('phoneNumber', callingNumber);
    formData.append('userExtension', userExtension);
    formData.append('refId', historyId);
    formData.append('status', 'makecall');
    formData.append('_token', token);

    fetch('{{ route("admin.call.make") }}', {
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
    document.getElementById('inputPhoneNumber').value = '';
  }

  function updateCallingTime() {
    let currentTime = new Date();

    let elapsedTime = new Date(currentTime - startTime);

    let formattedTime =
      ('0' + elapsedTime.getUTCHours()).slice(-2) + ':' +
      ('0' + elapsedTime.getUTCMinutes()).slice(-2) + ':' +
      ('0' + elapsedTime.getUTCSeconds()).slice(-2);

    document.getElementById('callingModal').querySelector('#callingTime').innerText = formattedTime;

    setTimeout(updateCallingTime, 1000);
  }
</script>
@endpush