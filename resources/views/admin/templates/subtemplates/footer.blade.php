<div id="incomingCalls" class="card bg-white border position-fixed p-4" style="width: 200px; height: 250px; top: 30%; right: 0%;">
  <div class="h-100 d-flex flex-column justify-content-between">
    <h5 class="mb-0 text-center" id="fromNumber"></h5>
    <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto" height="100" width="100" id="uploadedAvatar">
    <div class="text-center">
        <a href="#" id="callBtn" class="btn btn-success" fdprocessedid="0qb71c"><i class="fa-solid fa-phone"></i></a>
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
@push('scripts')
<script>
  // Function to make an AJAX request to retrieve the 'from_number' from HistoryCall
  function getFromNumber() {
    $.ajax({
      url: '{{ route('getFromNumber') }}', // Replace with your actual route to fetch the 'from_number'
      method: 'GET',
      success: function(data) {
      // console.log(data);
      // console.log((data && data.call_type_text == "Ringing"));
        if (data.call_type_text == "Ringing") {
          // If call_type_text is "Ringing", show the incomingCalls div
          document.getElementById('incomingCalls').style.display = 'flex';
        } else {
          // If call_type_text is not "Ringing", hide the incomingCalls div
          document.getElementById('incomingCalls').style.display = 'none';
        }
        // Update the 'from_number' content in the template
        document.getElementById('fromNumber').innerText = data.from_number;
        document.getElementById('callBtn').href = '{{ route('admin.call.create', ['phone_number' => "' + data.from_number + '" ]) }}';
      },
      error: function(error) {
        console.error('Error fetching from_number');
      }
    });
  }

  // Call the function when the document is ready
  $(document).ready(function() {
    getFromNumber();
  });
</script>
@endpush
