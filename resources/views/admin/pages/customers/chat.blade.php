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
                <div id="customerList" class="border" style="min-height: 400px; max-height: 400px; overflow-y: scroll; scroll-behavior: smooth;"></div>
            </div>
            <div id="messageContainer" class="col-md-8 ps-0">
                <div id="customerProfile" class="d-flex justify-content-between border p-2" style="min-height: 56px; max-height: 56px;"></div>
                <div class="border">
                    <div id="message" class="d-flex flex-column gap-2 mb-2 p-2" style="min-height: 312px; max-height: 312px; overflow-y: scroll; scroll-behavior: smooth;"></div>
                    <div id="textareaContainer" class="p-2" style="min-height: 79px; max-height: 79px;"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="text-nowrap p-4">
          <table class="table row-border hover compact datatableTicket" style="width: 100%;">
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
                <th>Created By</th>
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
                        <span class="badge bg-dark">Closed</span>
                      @elseif($activityId === 6)
                        <span class="badge bg-danger">Re-Open</span>
                      @endif
                    @elseif($ticket->status == 2)
                        <span class="badge bg-secondary">Inactive</span>
                    @else
                        <span class="badge bg-secondary">Draft</span>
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
                    <span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->isPast() ? 'Time out' : \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->diffForHumans() }}</span>
                  </td>
                  <td class="text-truncate" style="max-width: 200px;">{{ $ticket->user->name ?? '-' }}</td>
                  <td class="text-truncate" style="max-width: 200px;">
                    <form action="{{ route('admin.ticket.destroy', $ticket->id) }}" method="POST">
                      @csrf
                      @method('DELETE')
                      @if(auth()->user()->hasPermission('ticket-show'))
                        @if($ticket->status == 1)
                          <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                        @endif
                      @endif
                      @if($ticket->status == 1 || $ticket->status == 3)
                        @if ($activityId === 1)
                          @if(auth()->user()->hasPermission('ticket-edit'))
                          <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                          @endif
                        @endif
                      @endif
                      @if($ticket->status == 1)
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

<div class="modal" id="customerProfileModal" tabindex="-1" role="dialog">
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
    const urlParams = new URLSearchParams(window.location.search);
    const customerId = urlParams.get('customer-id');

    var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
        cluster: "{{env('PUSHER_APP_CLUSTER')}}",
        encrypted: true
    });

    var channel = pusher.subscribe('omni');

    $(document).ready(function() {
        let highlightedCustomerId;

        function getCustomerFromUrl() {
            const urlParams = new URLSearchParams(window.location.search);
            const customerId = urlParams.get('customer-id');
            if (customerId) {
                highlightCustomer(customerId);
                getMessage(customerId);
                showTextarea(customerId);
                putReadAt(customerId);
            }
        }

        getCustomerFromUrl();

        channel.bind('message', function (data) {
            let message = data.message;

            if (message.room_id == customerId) {
                let createdAt = new Date(message.created_at);
                let formattedTime = `${('0' + createdAt.getHours()).slice(-2)}:${('0' + createdAt.getMinutes()).slice(-2)}`;
                let messageTextLeft;

                if (message.type === 'text') {
                    messageTextLeft = `<div id="messageText" class="rounded-0 bg-white small p-2 border rounded-0 rounded-bottom rounded-end">${message.text}</div>`;
                } else {
                    messageTextLeft = `<div id="messageText" class="rounded-0 bg-white small p-2 border rounded-0 rounded-bottom rounded-end">
                        <a href="${message.file.url}" class="text-decoration-underline" target="_blank">${message.file.filename}</a>
                        ${message.text ? `<div class="lh-1">${message.text}</div>` : ''}
                    </div>`;
                }

                let html = `
                    <div class="d-flex gap-2 me-auto pe-4">
                        <input id="messageCheckbox" type="checkbox" class="form-check-input" style="flex-shrink: 0;" value="${message.id}">
                        <div>
                            ${messageTextLeft}
                            <div id="messageTime" class="text-start" style="font-size: 10px;">${formattedTime}</div>
                        </div>
                    </div>
                `;

                $('#message').append(html);

                scrollDown();
            }

        });

        function getCustomers() {
            $.ajax({
                url: '/admin/get-customers',
                type: 'GET',
                success: function(response) {
                    $('#customerList').empty();
                    var searchInput = $('#customerSearch').val().toLowerCase();
                    var filteredCustomers = response.customers.filter(function (customer) {
                        return customer.name.toLowerCase().includes(searchInput);
                    });

                    filteredCustomers.forEach(function(customer) {
                        var lastMessageData = getLastMessageData(customer);
                        var unreadMessagesCount = countUnreadMessages(customer);

                        var customerHtml = `
                            <div class="d-flex gap-2 p-2 border getCustomerId" data-customer-id="${customer.customer_id}">
                                <div class="col-2 avatar flex-shrink-0">
                                    <div class="avatar">
                                        <img src="${customer.avatar}" class="w-px-40 h-auto rounded-circle">
                                    </div>
                                </div>
                                <div class="col-7">
                                    <div class="small text-truncate fw-bold">${customer.name}</div>
                                    <div class="small text-truncate">${lastMessageData.text}</div>
                                </div>
                                <div class="col-3 text-end">
                                    <div class="small">${lastMessageData.time}</div>
                                    <div class="small text-success">
                                        ${unreadMessagesCount > 0 ? `<div class="small text-success">
                                            <span class="badge badge-center rounded-pill bg-primary">${unreadMessagesCount}</span>
                                        </div>` : ''}
                                    </div>
                                </div>
                            </div>
                        `;
                        $('#customerList').append(customerHtml);
                    });

                    if (highlightedCustomerId) {
                        highlightCustomer(highlightedCustomerId);
                    }
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }

        $('#customerSearch').keyup(function () {
            getCustomers();
        });

        getCustomers();

        setInterval(function() {
            getCustomers();
        }, 3000);

        $(document).on('click', '.getCustomerId', function() {
            showLoading();
            var customerId = $(this).data('customer-id');
            var url = '/admin/chat?customer-id=' + customerId;
            history.pushState(null, null, url);
            getMessage(customerId);
            highlightCustomer(customerId);
            showTextarea(customerId);
            putReadAt(customerId);
        });

        function highlightCustomer(customerId) {
            $('.getCustomerId').removeClass('bg-primary text-white');
            $('.getCustomerId[data-customer-id="' + customerId + '"]').addClass('bg-primary text-white');
            highlightedCustomerId = customerId;
        }

        function getMessage(customerId) {
            $.ajax({
                url: '/admin/get-message/' + customerId,
                type: 'GET',
                success: function(response) {
                    hideLoading();

                    $('#customerProfile').empty();

                    var customerProfile = `
                        <div class="d-flex">
                            <div class="avatar flex-shrink-0 me-3">
                            <div class="avatar">
                                <img src="${response.customer.avatar}" class="w-px-40 h-auto rounded-circle" id="customerProfileButton" data-bs-toggle="modal" data-bs-target="#customerProfileModal">
                            </div>
                            </div>
                            <div>
                            <div class="mb-0">${response.customer.name}</div>
                            <div class="small">${response.customer.account_uniq_id}</div>
                            </div>
                        </div>
                        <div>
                            ${response.customer.status !== 'resolved' ? '<button type="button" id="resolve" class="btn btn-danger loadingButton resolveButton">Resolve</button>' : ''}
                            <button type="button" id="addTicket" class="btn btn-primary loadingButton addTicketButton"><i class="fa-solid fa-plus"></i> Add Ticket</button>
                        </div>
                    `;

                    $('#customerProfile').append(customerProfile);

                    $('#customerProfileButton').on('click', function () {
                        var channelIcon;

                        if (response.customer.channel == 'wa_cloud') {
                            channelIcon = '<i class="fa-brands fa-whatsapp"></i>';
                        } else if (response.customer.channel == 'telegram') {
                            channelIcon = '<i class="fa-brands fa-telegram"></i>';
                        } else if (response.customer.channel == 'instagram') {
                            channelIcon = '<i class="fa-brands fa-instagram"></i>';
                        }

                        $('#customerCustomerId').html(response.customer.customer_id);
                        $('#customerName').html(response.customer.name);
                        $('#customerPhoneNumber').html(response.customer.account_uniq_id);
                        $('#customerChannel').html(channelIcon);
                        $('#customerStatus').html(response.customer.status);
                        $('#customerResolvedAt').html(response.customer.resolved_at);

                        $('#customerProfileModal').modal('show');
                    });

                    if (response.customer.status === 'resolved') {
                        resolved();
                    }

                    $('#message').empty();

                    response.customer.customer_messages.forEach(function(customerMessage) {
                        var createdAt = new Date(customerMessage.created_at);
                        var formattedTime = `${('0' + createdAt.getHours()).slice(-2)}:${('0' + createdAt.getMinutes()).slice(-2)}`;

                        if (customerMessage.type === 'text') {
                            messageTextLeft = `<div id="messageText" class="rounded-0 bg-white small p-2 border rounded-0 rounded-bottom rounded-end">${customerMessage.text}</div>`;
                        } else {
                            messageTextLeft = `<div id="messageText" class="rounded-0 bg-white small p-2 border rounded-0 rounded-bottom rounded-end">
                                <a href="${customerMessage.url}" class="text-decoration-underline" target="_blank">${customerMessage.name}</a>
                                ${customerMessage.text ? `<div class="lh-1">${customerMessage.text}</div>` : ''}
                            </div>`;
                        }

                        if (customerMessage.type === 'text') {
                            messageTextRight = `<div id="messageText" class="rounded-0 text-white small p-2 bg-primary rounded-0 rounded-bottom rounded-start">${customerMessage.text}</div>`;
                        } else {
                            messageTextRight = `<div id="messageText" class="rounded-0 text-white small p-2 bg-primary rounded-0 rounded-bottom rounded-start">
                                <a href="${customerMessage.url}" class="text-decoration-underline" target="_blank">${customerMessage.name}</a>
                                ${customerMessage.text ? `<div class="lh-1">${customerMessage.text}</div>` : ''}
                            </div>`;
                        }

                        if (customerMessage.participant_type === 'customer') {
                            var messageContainer = $(`
                                <div class="d-flex gap-2 me-auto pe-4">
                                    <input id="messageCheckbox" type="checkbox" class="form-check-input" style="flex-shrink: 0;" value="${customerMessage.customer_message_id}">
                                    <div>
                                        ${messageTextLeft}
                                        <div id="messageTime" class="text-start" style="font-size: 10px;">${formattedTime}</div>
                                    </div>
                                </div>
                            `);
                        } else {
                            var messageContainer = $(`
                                <div class="d-flex gap-2 ms-auto ps-4">
                                    <div>
                                        <div class="text-end small">${customerMessage.user.name}</div>
                                        ${messageTextRight}
                                        <div id="messageTime" class="text-end" style="font-size: 10px;">${formattedTime}</div>
                                    </div>
                                    <input id="messageCheckbox" type="checkbox" class="form-check-input" style="flex-shrink: 0;" value="${customerMessage.customer_message_id}">
                                </div>
                            `);
                        }

                        $('#message').append(messageContainer);

                        scrollDown();
                    });

                    $('#resolve').on('click', function () {
                        showLoadingButton();
                        putStatus(customerId);
                    });

                    $('#addTicket').on('click', function () {
                        var redirectUrl = '/admin/ticket/create';
                        var queryParams = {
                            ticket_type: 'omni',
                            customer_id: customerId,
                            channel: response.customer.channel,
                            account_uniq_id: response.customer.account_uniq_id,
                        };

                        var checkedValues = [];
                        $('#message input[type="checkbox"]:checked').each(function () {
                            checkedValues.push($(this).val());
                        });

                        queryParams.checked_values = checkedValues;

                        redirectUrl += '?' + $.param(queryParams);
                        window.location.href = redirectUrl;
                    });
                },
                error: function(xhr, status, error) {
                    console.error(xhr.responseText);
                }
            });
        }

        function putStatus(customerId) {
            $.ajax({
            url: '/admin/put-status/' + customerId,
            type: 'GET',
            dataType: 'json',
            success: function (response) {
                hideLoadingButton();
                $('.resolveButton').remove();
                $('.addTicketButton').html('<i class="fa-solid fa-plus"></i> Add Ticket');
                resolved();
            },
            error: function (error) {
                console.error(error);
            }
            });
        }

        function putReadAt(customerId) {
            $.ajax({
                url: '/admin/put-read-at/' + customerId,
                type: 'GET',
                dataType: 'json',
                success: function (response) {
                    console.log(response);
                },
                error: function (error) {
                    console.error(error);
                }
            });
        }

        function showTextarea(customerId){
            $('#textareaContainer').empty();

            var textareaContainer = `
                <form id="messageForm" class="bg-white d-flex gap-2" method="POST" enctype="multipart/form-data">
                    <textarea id="text" class="form-control" rows="2" placeholder="Type your message here" required></textarea>
                    <div class="d-flex align-items-end">
                        <button type="submit" id="" class="btn btn-icon btn-primary rounded-circle loadingButton submitButton"><i class="fa-solid fa-paper-plane"></i></button>
                    </div>
                </form>
            `;

            $('#textareaContainer').append(textareaContainer);

            $('#messageForm').submit(function (e) {
                e.preventDefault();
                showLoadingButton();
                var text = $('#text').val();

                $.ajax({
                    url: '/admin/post-message/' + customerId,
                    type: 'POST',
                    data: {
                        _token: $('meta[name="csrf-token"]').attr('content'),
                        text: text,
                    },
                    success: function (response) {
                        hideLoadingButton();

                        var text = $('#text').val('');

                        var customerMessage = response.response;

                        var createdAt = new Date(customerMessage.created_at);
                        var formattedTime = `${('0' + createdAt.getHours()).slice(-2)}:${('0' + createdAt.getMinutes()).slice(-2)}`;
                        let messageTextLeft;

                        if (customerMessage.type === 'text') {
                            messageTextRight = `<div id="messageText" class="rounded-0 text-white small p-2 bg-primary rounded-0 rounded-bottom rounded-start">${customerMessage.text}</div>`;
                        } else {
                            messageTextRight = `<div id="messageText" class="rounded-0 text-white small p-2 bg-primary rounded-0 rounded-bottom rounded-start">
                                <a href="${customerMessage.url}" class="text-decoration-underline" target="_blank">${customerMessage.name}</a>
                                ${customerMessage.text ? `<div class="lh-1">${customerMessage.text}</div>` : ''}
                            </div>`;
                        }



                        let html = `
                            <div class="d-flex gap-2 ms-auto ps-4">
                                <div>
                                    <div class="text-end small">${customerMessage.user.name}</div>
                                    ${messageTextRight}
                                    <div id="messageTime" class="text-end" style="font-size: 10px;">${formattedTime}</div>
                                </div>
                                <input id="messageCheckbox" type="checkbox" class="form-check-input" style="flex-shrink: 0;" value="${customerMessage.customer_message_id}">
                            </div>
                        `;

                        $('#message').append(html);

                        scrollDown();
                    },
                    error: function (error) {
                        console.error(error);
                    }
                });
            });
        }

        function getLastMessageData(customer) {
            var lastMessage = '';
            var lastMessageTime = '';

            if (customer.customer_messages.length > 0) {
                var lastMessageObject = customer.customer_messages[customer.customer_messages.length - 1];
                if (lastMessageObject.type === 'text') {
                    lastMessage = lastMessageObject.text;
                } else {
                    lastMessage = lastMessageObject.name;
                }
                var lastMessageCreatedAt = new Date(customer.customer_messages[customer.customer_messages.length - 1].created_at);
                var now = new Date();
                var timeDiff = now - lastMessageCreatedAt;
                if (timeDiff < 24 * 60 * 60 * 1000) {
                    lastMessageTime = lastMessageCreatedAt.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                } else {
                    lastMessageTime = lastMessageCreatedAt.toLocaleDateString([], { day: '2-digit', month: '2-digit', year: '2-digit' });
                }
            }

            return { text: lastMessage, time: lastMessageTime };
        }

        function countUnreadMessages(customer) {
            var unreadCount = 0;
            customer.customer_messages.forEach(function(message) {
                if (message.read_at === null) {
                    unreadCount++;
                }
            });
            return unreadCount;
        }

        function scrollDown() {
            var messageDiv = document.getElementById("message");
            messageDiv.scrollTop = messageDiv.scrollHeight;
        }

        function showLoading() {
            $('#customerProfile').html('<div class="mx-auto">Loading...</div>');
            $('#message').html('<div class="mx-auto">Loading...</div>');
        }

        function hideLoading() {
            $('#customerProfile').empty();
            $('#message').empty();
        }

        function showLoadingButton(){
            $('.resolveButton').html('<i class="fa-solid fa-spinner fa-spin"></i>');
            $('.addTicketButton').html('<i class="fa-solid fa-spinner fa-spin"></i>');
            $('.submitButton').html('<i class="fa-solid fa-spinner fa-spin"></i>');
            $('#text').attr('disabled', true);
            $('.loadingButton').attr('disabled', true);
        }

        function hideLoadingButton(){
            $('.resolveButton').html('Resolve');
            $('.addTicketButton').html('<i class="fa-solid fa-plus"></i> Add Ticket');
            $('.submitButton').html('<i class="fa-solid fa-paper-plane"></i>');
            $('#text').attr('disabled', false);
            $('.loadingButton').attr('disabled', false);
        }

        function resolved(){
            $('#text').attr('disabled', true);
            $('.submitButton').attr('disabled', true);
        }
    });
</script>
@endpush
