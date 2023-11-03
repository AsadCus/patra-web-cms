<div id="incomingCalls" class="card bg-white border position-fixed p-4" style="width: 200px; height: 250px; top: 30%; right: 0%; display: none;">
  <div class="h-100 d-flex flex-column justify-content-between">
    <h5 class="mb-0 text-center" id="fromNumber">085960221889</h5>
    <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto" height="100" width="100" id="uploadedAvatar">
    <div class="text-center">
        <a href="{{ url('/')}}/ticket/call/create/{{'085960221889'}}" id="callBtn" class="btn btn-success" fdprocessedid="0qb71c"><i class="fa-solid fa-phone"></i></a>
        <a href="#" class="btn btn-danger" fdprocessedid="j19fk"><i class="fa-solid fa-phone-slash"></i></a>
    </div>
  </div>
</div>
<footer class="content-footer footer bg-footer-theme">
  <div class="container-xxl d-flex flex-wrap justify-content-between py-2 flex-md-row flex-column">
    <div class="mb-2 mb-md-0">Copyright 2023 Prima Armada Raya All rights reserved.</div>
    {{-- <div><a href="" target="_blank" class="footer-link me-4">Documentation</a></div> --}}
  </div>
</footer>
{{-- @push('scripts')
<script>
  $(document).ready(function() {
    // Make an AJAX request to the API endpoint
    function showCall(params) {
      $.ajax({
          url: 'http://stu29.3cx.asia:8888/showallcalls',
          method: 'GET',
          success: function(data) {
              // Check if the received data matches the specified HTML content
              const expectedHtml = "<html><head></head><body></body></html>";
  
              if (data.trim() != expectedHtml) {
                  // If the received data matches, show the 'incomingCalls' div
                  $('#incomingCalls').show();
              } else {
                  // If it doesn't match, hide the 'incomingCalls' div
                  $('#incomingCalls').hide();
              }
          },
          error: function() {
              // If there's an error in fetching data, handle it here
              console.log('Error fetching data from the API.');
            }
            // console.log(url);
      });
    }

    var timeout = setInterval(showCall, 5000);    
  });
</script>
@endpush --}}
