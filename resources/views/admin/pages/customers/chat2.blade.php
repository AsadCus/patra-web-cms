@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="card">
    <div class="row p-2">
      <div class="col-md-4 pe-0">
        <div class="border p-2" style="min-height: 56px; max-height: 56px;">
          <input type="text" id="customerSearch" class="form-control" placeholder="Search...">
        </div>
        <div id="customerList" class="border" style="min-height: 400px; max-height: 400px; overflow-y: scroll;">
          {{-- <div class="d-flex justify-content-between gap-2 border p-2">
            <div class="avatar flex-shrink-0">
              <div class="avatar">
                <img src="{{ asset('admin/assets/img/avatars/1.png') }}" class="w-px-40 h-auto rounded-circle" />
              </div>
            </div>
            <div class="col-6">
              <div class="small text-truncate">Lorem ipsum dolor sit amet consectetur adipisicing elit. Dolor repellendus dolorum incidunt blanditiis eos excepturi suscipit! Ducimus voluptatem nihil id laudantium soluta? Expedita facilis neque tempore eos velit deserunt odit!</div>
              <i class="fa-brands fa-whatsapp"></i>
            </div>
            <div class="text-end">
              <div class="small text-success">Assigned</div>
              <div class="small">{{ now()->diffForHumans() }}</div>
            </div>
          </div> --}}
        </div>
      </div>
      <div class="col-md-8 ps-0">
        <div id="customerProfile" class="d-flex justify-content-between border p-2" style="min-height: 56px; max-height: 56px;">

        </div>
        <div class="border p-2">
          <div id="customerMessage" class="d-flex flex-column gap-2 mb-2" style="min-height: 312px; max-height: 312px; overflow-y: scroll;">
            {{-- <div class="d-flex ms-auto">
              <div class="rounded-0 rounded-top rounded-start text-end bg-primary text-white p-2 small">Lorem ipsum dolor sit amet consectetur adipiscing elit dictumst, donec facilisis pellentesque ac sagittis inceptos est torquent ultricies</div>
            </div>
            <div class="d-flex me-auto">
              <div class="rounded-0 rounded-top rounded-end text-start bg-white border p-2 small">Lorem ipsum dolor sit amet consectetur</div>
            </div> --}}
          </div>
          <div id="textareaContainer" style="min-height: 62px; max-height: 62px;">

          </div>
          {{-- <form class="bg-white d-flex gap-2" method="POST" enctype="multipart/form-data">
            <textarea class="form-control" rows="2" placeholder="Type your message here"></textarea>
            <div class="d-flex align-items-end">
              <button type="button" class="btn btn-icon btn-primary rounded-circle"><i class="fa-solid fa-paper-plane"></i></button>
            </div>
          </form> --}}
        </div>
      </div>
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
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  $(document).ready(function () {
      function getParameterByName(name) {
        var url = new URL(window.location.href);
        return url.searchParams.get(name);
      }

      function getCustomerFromUrl() {
        var customerId = getParameterByName('customer-id');
        if (customerId) {
          getCustomer(customerId);
          showTextarea(customerId);
          putReadAt(customerId);
        }
      }

      getCustomerFromUrl();

      function getCustomers(){
        $.ajax({
          url: '/admin/get-customers',
          type: 'GET',
          dataType: 'json',
          success: function (response) {
              var currentCustomerId = getParameterByName('customer-id');
              $('#customerList').empty();

              var searchInput = $('#customerSearch').val().toLowerCase();
              var filteredCustomers = response.customers.filter(function (customer) {
                  return customer.name.toLowerCase().includes(searchInput);
              });

              filteredCustomers.forEach(function (customer) {
                  var lastCustomerMessage = customer.customer_messages
                      .filter(function (message) {
                          return message.participant_type === 'customer';
                      })
                      .reduce(function (latestMessage, currentMessage) {
                          return !latestMessage || currentMessage.created_at > latestMessage.created_at ? currentMessage : latestMessage;
                      }, null);

                  var lastActivity = lastCustomerMessage ? lastCustomerMessage.created_at : customer.created_at;

                  var unreadMessagesCount = customer.customer_messages.filter(function (message) {
                      return message.read_at === null && message.participant_type === 'customer';
                  }).length;

                  var channelIcon;
                  if (customer.channel === 'wa_cloud') {
                      channelIcon = '<i class="fa-brands fa-whatsapp"></i>';
                  } else if (customer.channel === 'telegram') {
                      channelIcon = '<i class="fa-brands fa-telegram"></i>';
                  } else if (customer.channel === 'instagram') {
                      channelIcon = '<i class="fa-brands fa-instagram"></i>';
                  }

                  var customerList = `
                      <div class="d-flex gap-2 border p-2 background ${customer.customer_id === currentCustomerId ? 'bg-primary text-white' : ''}" data-customer-id="${customer.customer_id}">
                          <div class="avatar flex-shrink-0">
                              <div class="avatar">
                                  <img src="${customer.avatar}" class="w-px-40 h-auto rounded-circle">
                              </div>
                          </div>
                          <div class="w-100">
                              <div class="small text-truncate">${customer.name}</div>
                              ${channelIcon}
                          </div>
                          <div class="col-4 text-end">
                            <div class="small">${moment(lastActivity).locale('id').fromNow()}</div>
                            ${unreadMessagesCount > 0 ? `
                              <div class="small text-success">
                                  <span class="badge badge-center rounded-pill bg-primary">${unreadMessagesCount}</span>
                              </div>
                            ` : ''}
                            <div class="small text-success">${customer.status}</div>
                          </div>
                      </div>
                  `;
                  $('#customerList').append(customerList);
              });

              $('.background').click(function() {
                  var customerId = $(this).data('customer-id');
                  showLoading();
                  getCustomer(customerId);
                  hideTextarea();
                  showTextarea(customerId);
                  putReadAt(customerId);
                  const baseUrl = 'http://127.0.0.1:8000/admin/chat';
                  const queryParams = `?customer-id=${customerId}`;
                  const finalUrl = baseUrl + queryParams;
                  history.pushState(null, null, finalUrl);
                  $('.background').removeClass('bg-primary text-white');
                  $(this).addClass('bg-primary text-white');
              });
          },
          error: function (error) {
              console.error(error);
          }
        });
      }

      $('#customerSearch').keyup(function () {
          getCustomers();
      });

      setInterval(getCustomers, 3000);
      getCustomers();

      function getCustomer(customerId) {
        $.ajax({
          url: '/admin/get-customer/' + customerId,
          type: 'GET',
          dataType: 'json',
          success: function (response) {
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

            $('#customerMessage').empty();
            response.customer.customer_messages.forEach(function (customerMessage) {
              var formattedText = customerMessage.text.replace(/\n/g, '<br>');
              var customerMessageRight = `
                <div class="d-flex gap-2 ms-auto">
                  <div class="rounded-0 rounded-top rounded-start bg-primary text-white p-2 small">${formattedText}</div>
                  <input class="form-check-input" type="checkbox" value="${customerMessage.id}" id="">
                </div>
              `;
              var customerMessageLeft = `
                <div class="d-flex gap-2 me-auto">
                  <input class="form-check-input" type="checkbox" value="${customerMessage.id}" id="">
                  <div class="rounded-0 rounded-top rounded-end bg-white border p-2 small">${formattedText}</div>
                </div>
              `;

              if (customerMessage.participant_type === 'customer') {
                  $('#customerMessage').append(customerMessageLeft);
              } else {
                  $('#customerMessage').append(customerMessageRight);
              }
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
                $('#customerMessage input[type="checkbox"]:checked').each(function () {
                    checkedValues.push($(this).val());
                });

                queryParams.checked_values = checkedValues;

                redirectUrl += '?' + $.param(queryParams);
                window.location.href = redirectUrl;
            });

            $('#resolve').on('click', function () {
                showLoadingButton();
                putStatus(customerId);
            });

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
          },
          error: function (error) {
              console.error(error);
          }
        });
      }

    function showTextarea(customerId){
        var textareaContainer = `
            <form id="messageForm" class="bg-white d-flex gap-2" method="POST" enctype="multipart/form-data">
            <textarea id="text" class="form-control" rows="2" placeholder="Type your message here" required></textarea>
            <div class="d-flex align-items-end">
                <button type="submit" id="" class="btn btn-icon btn-primary loadingButton submitButton rounded-circle"><i class="fa-solid fa-paper-plane"></i></button>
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
                    console.error(text);
                },
                error: function (error) {
                    console.error(error);
                }
            });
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

      function putStatus(customerId) {
        $.ajax({
          url: '/admin/put-status/' + customerId,
          type: 'GET',
          dataType: 'json',
          success: function (response) {
            hideLoadingButton();
          },
          error: function (error) {
              console.error(error);
          }
        });
      }

      function hideTextarea(){
        $('#textareaContainer').empty();
      }

      function showLoading() {
        $('#customerProfile').html('<div class="mx-auto">Loading...</div>');
        $('#customerMessage').html('<div class="mx-auto">Loading...</div>');
      }

      function hideLoading() {
        $('#customerProfile').empty();
        $('#customerMessage').empty();
      }

      function showLoadingButton(){
        $('.resolveButton').html('<i class="fa-solid fa-spinner fa-spin"></i>');
        $('.addTicketButton').html('<i class="fa-solid fa-spinner fa-spin"></i>');
        $('.submitButton').html('<i class="fa-solid fa-spinner fa-spin"></i>');
        $('#text').attr('disabled', true);
        $('.loadingButton').attr('disabled', true);
      }

      function hideLoadingButton(){
        $('.resolveButton').remove();
        $('.addTicketButton').html('<i class="fa-solid fa-plus"></i> Add Ticket');
        $('.submitButton').html('<i class="fa-solid fa-paper-plane"></i>');
        $('#text').attr('disabled', false);
        $('.loadingButton').attr('disabled', false);
      }

      $(document).ready(function () {
        function scrollToBottom() {
            var container = document.getElementById('customerMessage');
            container.scrollTop = container.scrollHeight;
            container2.scrollTop = container2.scrollHeight;
        }

        window.addEventListener('load', scrollToBottom);
      });

      // function getCustomersAPI(){
      //   $.ajax({
      //     url: '/admin/get-customers-api',
      //     type: 'GET',
      //     dataType: 'json',
      //     success: function (response) {
      //       console.error(response);
      //     },
      //     error: function (error) {
      //       console.error(error);
      //     }
      //   });
      // }

      // setInterval(getCustomersAPI, 3000);
      // getCustomersAPI();
  });
</script>
@endpush
