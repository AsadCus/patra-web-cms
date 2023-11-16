{{-- /* -------------------------------------------------------------------------- */
/*                        kotak ketika panggilan masuk                        */
/* -------------------------------------------------------------------------- */ --}}
<div id="placeCall" class="position-fixed" style=" right: 0%; z-index: 999;">
  <div class="card bg-white border p-4 incomingCalls" id="forCopy" style="width: 200px; height: 250px; top: 30%; display: none;">
    <div class="h-100 d-flex flex-column justify-content-between">
      <h5 class="mb-0 text-center fromNumber" >085960221889</h5>
      <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto" height="100" width="100" id="uploadedAvatar">
      <div class="text-center">
          <a href="{{ url('/')}}/admin/ticket/call/create/" class="btn btn-success callBtn" fdprocessedid="0qb71c"><i class="fa-solid fa-phone"></i></a>
          <a href="{{ ''}}" class="btn btn-danger" fdprocessedid="j19fk"><i class="fa-solid fa-phone-slash"></i></a>
      </div>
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
  const ext = "{{auth()->user()->extension ?? ''}}"
  $(document).ready(function() {
    // Make an AJAX request to the API endpoint
    var pusher = new Pusher('{{env("PUSHER_APP_KEY")}}', {
        cluster: '{{env("PUSHER_APP_CLUSTER")}}'
    });
    let arr = []; 
    let x = 0

      var channel = pusher.subscribe('incoming-call');
      channel.bind('incoming-call-event', function (data) {
        // let caller = (data.message);
        $.each( data.message, function( i, val ) {
          console.log(val.from_number)
          // console.log($.inArray(val.from_number, arr));
          if ($.inArray(val.from_number, arr) == -1 && val.from_number != ext) {
            arr[x] = val.from_number
            x++ 
          }
          else{
          }
        });

        console.log(arr)
        
        $.each( arr, function( ix, valx ){
          // console.log($(document).find('#placeCall').find('#'+valx).length);
          let forClone = $('#forCopy').clone()
          forClone.attr('id', valx)
          forClone.find('.fromNumber').text(valx)
          forClone.find('.callBtn').attr('href', (forClone.find('.callBtn').attr('href') + valx))
          forClone.attr('style', 'width: 200px; height: 250px; top: 30%; margin-top: 10px; margin-right: 10px')

          if ($(document).find('#placeCall').find('#'+valx).length == 0) {
            $('#placeCall').append(forClone)
          }
        })
        
      });
  });

  $(document).on("click", ".setStatus", function() {
        let status = $(this).attr('data-id_status')
        let color = $(this).attr('data-color')
        let label = $(this).attr('data-label')
        let colorBfr = $(document).find('.placeLabel').attr('data-color')

        $.ajax({
            url: '{{ env("APP_URL_PATRA") }}/api/v2/setstatus/'+ ext + '/' + status,
            type: 'GET',
            data: {},
            success: function (response) {
                console.log('status berubah', status)
                $(document).find('.placeLabel').removeClass(colorBfr).addClass('bg-' + color).text(label).attr('data-color', 'bg-' + color)
            },
            error: function (error) {
            }
        });
      });
</script>
@endpush
