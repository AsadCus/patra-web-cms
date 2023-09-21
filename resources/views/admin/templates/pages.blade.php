<!DOCTYPE html>
<html lang="en" class="light-style layout-menu-fixed" dir="ltr" data-theme="theme-default" data-assets-path="{{ asset('admin/assets/') }}" data-template="vertical-menu-template-free">
  <head>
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
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/fonts/boxicons.css') }}" />
    <!-- Core CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/core.css') }}" class="template-customizer-core-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/css/theme-default.css') }}" class="template-customizer-theme-css" />
    <link rel="stylesheet" href="{{ asset('admin/assets/css/demo.css') }}" />
    <!-- Vendors CSS -->
    <link rel="stylesheet" href="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') }}" />
    <link href="{{ asset('admin/drag-drop-image-uploader/dist/image-uploader.min.css') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.css" />
    @stack('stylesheets')
    <!-- Page CSS -->
    <!-- Helpers -->
    <script src="{{ asset('admin/assets/vendor/js/helpers.js') }}"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->
    <!--? Config:  Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file.  -->
    <script src="{{ asset('admin/assets/js/config.js') }}"></script>
  <style>
    ::-webkit-resizer{
      display: none;
    }
    #map {
      height: 100%;
    }
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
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
    <script src="{{ asset('admin/assets/vendor/libs/jquery/jquery.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/libs/popper/popper.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/js/bootstrap.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') }}"></script>
    <script src="{{ asset('admin/assets/vendor/js/menu.js') }}"></script>

    <!-- endbuild -->
    <!-- Vendors JS -->
    <!-- Main JS -->
    <script src="{{ asset('admin/assets/js/main.js') }}"></script>
    <!-- Page JS -->
    <!-- Place this tag in your head or just before your close body tag. -->
    <script async src="https://buttons.github.io/buttons.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>
    <script src="{{ asset('admin/drag-drop-image-uploader/dist/image-uploader.min.js') }}"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBoIAb25f1-LUjLVkl6hRl8S_iBeaAEmxU&callback=initMap&libraries=places&v=weekly" defer></script>
    <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
    @stack('scripts')

    <script type="text/javascript">
      $('.delete').click(function(){
        Swal.fire({
          title: "Are you sure?",
          text: "Lorem ipsum, dolor sit amet consectetur adipisicing elit. Natus amet dolore ex saepe, incidunt accusamus distinctio voluptatum esse recusandae. Beatae dicta tempora culpa libero suscipit quam vero ad, corporis soluta.",
          icon: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Yes, delete it",
          closeOnConfirm: false
        }).then((result) => {
          if(result.isConfirmed){
            Swal.fire({
              title:  'Deleted',
              text: 'You have successfully deleted',
              icon: 'success',
              confirmButtonText: 'OK',
            }).then((result2) => {
              if(result2.isConfirmed){
                $(this).closest("form").submit();
              }
            });
          }else if(result.dismiss === Swal.DismissReason.cancel){
            Swal.fire('Cancelled', 'Your action has been cancelled.', 'error');
          }
        });
      });
    </script>

    <script type="text/javascript">
      $(document).ready( function () {
        $('#table').DataTable();
      });
    </script>

    <script type="text/javascript">
      $(document).ready( function () {
        $('form').on('submit', function() {
          $.LoadingOverlay("show");

          setTimeout(function(){
              $.LoadingOverlay("hide");
          }, 3000);
        });
      });
    </script>
    
    <script type="text/javascript">
    let provinceName, cityName, districtName, subdistrictName
      $(document).ready(function () {
        $('#province').on('change', function () {
            var provinceId = $(this).val();
            provinceName = $(this).children("option:selected").text();
            console.log(provinceName)
            if (provinceId) {
                $.ajax({
                    url: '/admin/get-cities',
                    type: 'GET',
                    data: { province_id: provinceId },
                    success: function (data) {
                        $('#city').empty();
                        $('#city').append('<option value="">Open this select menu</option>');
                        $.each(data, function (key, value) {
                            $('#city').append('<option value="' + value.city_id + '">' + value.city_name + '</option>');
                        });
                    }
                });
                initMap();
            } else {
                $('#city').empty();
                $('#district').empty();
            }
        });

        $('#city').on('change', function () {
            var cityId = $(this).val();
            cityName = $(this).children("option:selected").text();
            console.log(cityName)
            if (cityId) {
                $.ajax({
                    url: '/admin/get-districts',
                    type: 'GET',
                    data: { city_id: cityId },
                    success: function (data) {
                        $('#district').empty();
                        $('#district').append('<option value="">Open this select menu</option>');
                        $.each(data, function (key, value) {
                            $('#district').append('<option value="' + value.dis_id + '">' + value.dis_name + '</option>');
                        });
                    }
                });
                initMap();
            } else {
                $('#district').empty();
            }
        });

        $('#district').on('change', function () {
            var districtId = $(this).val();
            districtName = $(this).children("option:selected").text();
            console.log(districtName)
            if (districtId) {
                $.ajax({
                    url: '/admin/get-subdistricts',
                    type: 'GET',
                    data: { district_id: districtId },
                    success: function (data) {
                        $('#subdistrict').empty();
                        $('#subdistrict').append('<option value="">Open this select menu</option>');
                        $.each(data, function (key, value) {
                            $('#subdistrict').append('<option value="' + value.subdis_id + '">' + value.subdis_name + '</option>');
                        });
                    }
                });
                initMap();
            } else {
                $('#subdistrict').empty();
                $('#district').empty();
            }
        });

        $('#subdistrict').on('change', function () {
            var subdistrictId = $(this).val();
            subdistrictName = $(this).children("option:selected").text();
            console.log(subdistrictName);
            initMap();
        });
      });
      
      function initMap() {
        let myLatlng ;
        const map = new google.maps.Map(document.getElementById("map"), {
          zoom: 15,
          center: myLatlng,
        });
        
        let requestQuery = subdistrictName + ', ' + districtName + ', ' + cityName + ', ' + provinceName
        let request = {
          query: requestQuery,
          fields: ["name", "geometry"],
        };
      
        service = new google.maps.places.PlacesService(map);
        service.findPlaceFromQuery(request, (results, status) => {
          console.log(results);
        if (status === google.maps.places.PlacesServiceStatus.OK && results) {
            map.setCenter(results[0].geometry.location);
          }
        });
        let infoWindow = new google.maps.InfoWindow({
          content: "Click the map to get Lat/Lng!",
          position: myLatlng,
        });
      
        infoWindow.open(map);
        map.addListener("click", (mapsMouseEvent) => {
          infoWindow.close();
          infoWindow = new google.maps.InfoWindow({
            position: mapsMouseEvent.latLng,
            disableAutoPan: true,
          });
          infoWindow.setContent(
            JSON.stringify(mapsMouseEvent.latLng.toJSON(), null, 2),
          );
          infoWindow.open(map);

          const locationInput = document.querySelector('input[name="location"]');
          locationInput.value = mapsMouseEvent.latLng.lat() + ', ' + mapsMouseEvent.latLng.lng();
        });
      }
      
      window.initMap = initMap;
    </script>

    <script type="text/javascript">
    </script>
  </body>
</html>