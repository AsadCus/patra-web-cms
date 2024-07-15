@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl container-p-y">
  <div class="card">
    <div class="row p-2">
      <div class="col-md-4 pe-0">
        <div class="border p-2" style="min-height: 56px; max-height: 56px;">
          <input type="text" id="customerSearch" class="form-control" placeholder="Search...">
        </div>
        <div id="customerList" class="border" style="min-height: 400px; max-height: 400px; overflow-y: scroll;"></div>
      </div>
      <div id="messageContainer" class="col-md-8 ps-0">
        <div id="customerProfile" class="d-flex justify-content-between border p-2" style="min-height: 56px; max-height: 56px;"></div>
        <div class="border">
            <div id="message" class="d-flex flex-column gap-2 mb-2 p-2" style="min-height: 312px; max-height: 312px; overflow-y: scroll;">
                <div class="d-flex gap-2 me-auto pe-4">
                    <input id="messageCheckbox" type="checkbox" class="form-check-input" style="flex-shrink: 0;" value="${customerMessage.id}" id="">
                    <div>
                        <div id="messageText" class="rounded-0 bg-white small p-2 border">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta cumque fugiat error modi hic velit necessitatibus rerum eius. Maxime quisquam recusandae ut incidunt doloremque cupiditate unde ipsam? Et, cupiditate perspiciatis!</div>
                        <div id="messageTime" class="text-start" style="font-size: 10px;"></div>
                    </div>
                </div>
                <div class="d-flex gap-2 ms-auto ps-4">
                    <div>
                        <div id="messageText" class="rounded-0 text-white small p-2 bg-primary">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dicta cumque fugiat error modi hic velit necessitatibus rerum eius. Maxime quisquam recusandae ut incidunt doloremque cupiditate unde ipsam? Et, cupiditate perspiciatis!</div>
                        <div id="messageTime" class="text-end" style="font-size: 10px;"></div>
                    </div>
                    <input id="messageCheckbox" type="checkbox" class="form-check-input" style="flex-shrink: 0;" value="${customerMessage.id}" id="">
                </div>
            </div>
            <div id="textareaContainer" class="p-2" style="min-height: 79px; max-height: 79px;">
                <form id="messageForm" class="bg-white d-flex gap-2" enctype="multipart/form-data">
                <textarea class="form-control" id="text" rows="2" placeholder="Type your message here" required></textarea>
                <div class="d-flex align-items-end">
                    <button id="sendMessageButton" type="button" class="btn btn-icon btn-primary rounded-circle"><i class="fa-solid fa-paper-plane"></i></button>
                </div>
                </form>
            </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal" id="customerModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Customer</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div id="customerCustomerId"></div>
        <div id="customerName"></div>
        <div id="customerPhoneNumber"></div>
        <div id="customerChannel"></div>
        <div id="customerStatus"></div>
        <div id="customerResolvedAt"></div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
      cluster: "{{env('PUSHER_APP_CLUSTER')}}",
      encrypted: true
  });

  const urlParams = new URLSearchParams(window.location.search);
  const customerId = urlParams.get('customer-id');

  var channel = pusher.subscribe('omni');

  channel.bind('message', function (data) {
    let newMessage = data.message;
    console.log(newMessage);

    let html;
    if(newMessage.room_id == customerId){
        html = $('<div class="d-flex gap-2 me-auto"></div>');
        html.append('<input class="form-check-input" type="checkbox" value="" id="">');
        html.append('<div class="rounded-0 rounded-top rounded-end bg-white border p-2 small placeContentChat"></div>');
        html.find('.placeContentChat').html(newMessage.text);
        $('#customerMessage').append(html);
    }
  });
</script>





{{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
      cluster: "{{env('PUSHER_APP_CLUSTER')}}",
      encrypted: true
  });

  var channel = pusher.subscribe('omni');
  console.log(channel);

  channel.bind('message', function (data) {
    let newMessage = JSON.parse(data.message);
    console.log(newMessage);

    let html;
    let formattedDate = moment(newMessage.created_at).format('H:mm:ss');
    let currentUserID = '<?php echo json_encode($currentUserID); ?>';

    if(newMessage.ticket_id == '{{ $ticket->id }}'){
        if (newMessage.user_id == currentUserID) {
            html = $('#messageContainerLeft').clone();
        } else {
            html = $('#messageContainerRight').clone();
        }
    }

    html.find('.placeTimeChat').text(formattedDate);
    html.find('.placeContentChat').html(newMessage.content);
    html.attr('style', '');
    $('#customerMessage').append(html);
  });
</script> --}}














<script>
  $(document).ready(function() {
    const urlParams = new URLSearchParams(window.location.search);
    const customerId = urlParams.get('customer-id');
    $('#sendMessageButton').click(function() {
        $.ajax({
            url: '/admin/post-message/' + customerId,
            type: 'POST',
            data: {
                _token: $('meta[name="csrf-token"]').attr('content'),
                text: $('#text').val(),
            },
            success: function(response) {
                console.log(response);
                $('#text').val('');
            },
            error: function(xhr, status, error) {
                console.error(error);
            }
        });
    });

    var highlightedCustomerId;

    function highlightCustomer(customerId) {
        $('.getCustomerId').removeClass('bg-primary text-white'); // Remove highlighting from all elements
        $('.getCustomerId[data-customer-id="' + customerId + '"]').addClass('bg-primary text-white'); // Add highlighting to the specific customer
        highlightedCustomerId = customerId; // Update the highlighted customer ID
    }

    function getCustomers() {
        $.ajax({
            url: '{{ route("admin.get-customers") }}',
            type: 'GET',
            success: function(response) {
                $('#customerList').html(response);
                if (highlightedCustomerId) {
                    highlightCustomer(highlightedCustomerId); // Reapply highlighting after content refresh
                }
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function getMessage(customerId) {
        $.ajax({
            url: '/admin/get-message/' + customerId,
            type: 'GET',
            success: function(response) {
                $('#customerMessage').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function getProfile(customerId) {
        $.ajax({
            url: '/admin/get-profile/' + customerId,
            type: 'GET',
            success: function(response) {
                $('#customerProfile').html(response);
            },
            error: function(xhr, status, error) {
                console.error(xhr.responseText);
            }
        });
    }

    function checkURLForCustomerId() {
        const urlParams = new URLSearchParams(window.location.search);
        const customerId = urlParams.get('customer-id');
        if (customerId) {
            getProfile(customerId);
            highlightCustomer(customerId);
        }
    }

    function checkURLForCustomerIdForInterval() {
        const urlParams = new URLSearchParams(window.location.search);
        const customerId = urlParams.get('customer-id');
        if (customerId) {
            getMessage(customerId);
        }
    }

    checkURLForCustomerId();

    setInterval(function() {
        getCustomers();
        // checkURLForCustomerIdForInterval();
    }, 3000);

    $(document).on('click', '.getCustomerId', function() {
        var customerId = $(this).data('customer-id');
        var url = '/admin/chat?customer-id=' + customerId;
        history.pushState(null, null, url);
        getMessage(customerId);
        getProfile(customerId);
        highlightCustomer(customerId);
        console.log(customerId);
    });
  });
</script>
@endpush
