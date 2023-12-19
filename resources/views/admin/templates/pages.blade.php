<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="" data-template="vertical-menu-template-free">
  <head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <title>@yield('title')</title>
    <meta name="description" content="" />
    <link rel="icon" type="image/x-icon" href="{{ asset('PRIMA2.png') }}" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/fonts/boxicons.css').'?v='.rand() }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/core.css').'?v='.rand() }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/theme-default.css').'?v='.rand() }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/demo.css').'?v='.rand() }}" />
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css').'?v='.rand() }}" />

    <script src="{{ asset('admin/assets/vendor/libs/jquery/jquery.min.js').'?v='.rand() }}"></script>
    <script src="{{ asset('admin/assets/vendor/js/helpers.js').'?v='.rand() }}"></script>
    <script src="{{ asset('admin/assets/js/config.js').'?v='.rand() }}"></script>
    <script src="https://code.jquery.com/jquery-3.6.4.js"></script>
    <style>
      ::-webkit-resizer{
        display: none;
      }
      .dataTables_scroll{
        margin: 10px 0px;
      }
    </style>

    @stack('styles')
  </head>
  <body id="dashboardTab">
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        @include('admin.templates.subtemplates.sidebar')
        <div class="layout-page">
          @include('admin.templates.subtemplates.navbar')
          <div class="content-wrapper">
            @yield('content')
            @include('admin.templates.subtemplates.footer')
            <div class="content-backdrop fade"></div>
          </div>
        </div>
      </div>
      <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <script src="{{ asset('admin/assets/vendor/js/bootstrap.min.js').'?v='.rand() }}"></script>
    <script src="{{ asset('admin/assets/vendor/js/menu.js').'?v='.rand() }}"></script>
    <script src="{{ asset('admin/assets/js/main.js').'?v='.rand() }}"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

    @include('admin.templates.scripts.staticLoadMore')
    @include('admin.templates.scripts.clock')
    @include('admin.templates.scripts.datatable')
    @include('admin.templates.scripts.global-scripts')
    @include('admin.templates.scripts.image-uploader')
    @include('admin.templates.scripts.jquery-ui')
    @include('admin.templates.scripts.lightbox')
    @include('admin.templates.scripts.loading-overlay')
    @include('admin.templates.scripts.map')
    @include('admin.templates.scripts.quill')
    @include('admin.templates.scripts.select2')
    @include('admin.templates.scripts.sweetalert')
    @include('admin.templates.scripts.timeline')
    @include('admin.templates.scripts.year-selector')
    @include('admin.templates.scripts.input')

    @stack('scripts')
  </body>
</html>
