<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="" data-template="vertical-menu-template-free">
  <head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title')</title>
    <meta name="description" content="" />
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('PRIMA2.png') }}" />
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />
    <!-- Icons. Uncomment required icon fonts -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/fonts/boxicons.css').'?v='.rand() }}" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/core.css').'?v='.rand() }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/theme-default.css').'?v='.rand() }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/demo.css').'?v='.rand() }}" />
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css').'?v='.rand() }}" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @stack('styles')
    <!-- Page CSS -->
    <!-- Helpers -->
    <script src="{{ asset('admin/assets/vendor/js/helpers.js').'?v='.rand() }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('admin/assets/js/config.js').'?v='.rand() }}"></script>
  <style>
    ::-webkit-resizer{
      display: none;
    }
    .dataTables_scroll{
      margin: 10px 0px;
    }
  </style>
  </head>
  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->
        @include('admin.templates.subtemplates.sidebar')
        <!-- / Menu -->
        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->
          @include('admin.templates.subtemplates.navbar')
          <!-- / Navbar -->
          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            @yield('content')
            <!-- / Content -->
            <!-- Footer -->
            @include('admin.templates.subtemplates.footer')
            <!-- / Footer -->
            <div class="content-backdrop fade"></div>
          </div>
          <!-- Content wrapper -->
        </div>
        <!-- / Layout page -->
      </div>
      <!-- Overlay -->
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->
    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->
    <script src="{{ asset('admin/assets/vendor/libs/jquery/jquery.min.js').'?v='.rand() }}"></script>
    {{-- <script src="{{ asset('admin/assets/vendor/libs/popper/popper.js').'?v='.rand() }}"></script> --}}
    <script src="{{ asset('admin/assets/vendor/js/bootstrap.min.js').'?v='.rand() }}"></script>
    <script src="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js').'?v='.rand() }}"></script>
    <script src="{{ asset('admin/assets/vendor/js/menu.js').'?v='.rand() }}"></script>

    {{-- <script type="javascript" src="https://momentjs.com/downloads/moment.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <!-- endbuild -->
    <!-- Vendors JS -->
    <!-- Main JS -->
    <script src="{{ asset('admin/assets/js/main.js').'?v='.rand() }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <!-- Page JS -->
    <!-- Place this tag in your head or just before your close body tag. -->
    {{-- <script async src="https://buttons.github.io/buttons.js"></script> --}}

    {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script> --}}
    <script>
      function updateClock() {
          const now = new Date();
          const hours = String(now.getHours()).padStart(2, '0');
          const minutes = String(now.getMinutes()).padStart(2, '0');
          const seconds = String(now.getSeconds()).padStart(2, '0');
          const timeString = `${hours}:${minutes}:${seconds}`;
          document.getElementById('timeClock').innerText = timeString;
      }

      setInterval(updateClock, 1000);

      updateClock();
    </script>

<script>
    var pusher = new Pusher("f0f69c0d22ba85c93f21", {
      cluster: "ap1",
    });

    $(document).ready(function() {
        $.ajax({
            url: "https://api-command-center.par.co.id/api/v2/dashboard",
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

    @stack('scripts')
    @stack('plugins')
  </body>
</html>
