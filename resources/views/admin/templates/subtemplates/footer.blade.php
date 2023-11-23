{{-- /* -------------------------------------------------------------------------- */
/*                        kotak ketika panggilan masuk                        */
/* -------------------------------------------------------------------------- */ --}}
<div id="placeCall" class="position-fixed" style=" right: 0%; z-index: 999999999999999999999999999;">
  <div class="card bg-white border p-4 incomingCalls" id="forCopy" style="width: 200px; height: 250px; top: 30%; display: none;">
    <div class="h-100 d-flex flex-column justify-content-between">
      <h5 class="mb-0 text-center fromNumber" >085960221889</h5>
      <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto" height="100" width="100" id="uploadedAvatar">
      <div class="text-center">
          <a href="{{ url('/')}}/admin/ticket/create" class="btn btn-success callBtn" fdprocessedid="0qb71c"><i class="fa-solid fa-phone"></i></a>
          {{-- <a href="{{ ''}}" class="btn btn-danger" fdprocessedid="j19fk"><i class="fa-solid fa-phone-slash"></i></a> --}}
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
    var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
        cluster: "{{env('PUSHER_APP_CLUSTER')}}"
    });
    let x = 0

      var channel = pusher.subscribe('incoming-call');
      channel.bind('incoming-call-event', function (data) {
        // let caller = (data.message);
        $.each( data.message, function( i, val ) {
          console.log(val.from_number)
          // console.log($.inArray(val.from_number, arr));
          if ($.inArray(val.from_number, arr) == -1 && (val.from_number != ext || val.to_number != ext)) {
                if (val.call_type_text == 'Ringing') {
                    arr[x] = val.from_number
                    x++
                }
        }
            else{
            }
        });

        console.log(arr)

        $.each( arr, function( ix, valx ){
          // console.log($(document).find('#placeCall').find('#'+valx).length);
          let forClone = $('#forCopy').clone()
          forClone.attr('id', 'phone-' + valx)
          forClone.attr('data-time', moment().format('d MMM Y H:m:s'))
          forClone.find('.fromNumber').text(valx)
          forClone.find('.callBtn').attr('href', (forClone.find('.callBtn').attr('href') + '?ticket_type=call&phone_number=' + valx))
          forClone.attr('style', 'width: 200px; height: 250px; top: 30%; margin-top: 10px; margin-right: 10px')

          if ($(document).find('#placeCall').find('#phone-'+valx).length == 0) {
            $('#placeCall').append(forClone)
          }
        })

      });


    var secondPusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
        cluster: "{{env('PUSHER_APP_CLUSTER')}}"
    });

    var second_channel = secondPusher.subscribe('post-call');
      second_channel.bind('post-call-event', function (data) {
        let from = (data.message.from_number);
        console.log('runn-close')
        let caller = from.replace('Ext.', '')
        // $(document).find("#incomingCalls tr").each(function() {
        //     let idTr = $(this).attr('id')
        //     if (idTr == caller) {
        //         $(this).remove()
        //     }
        // });

        $(document).find(".incomingCalls").each(function() {
            let idInc = $(this).attr('id')
            if (idInc == ('phone-' + caller)) {
                $(this).remove()
            }
        });

      });
  });

  function deleteCall() {

    $(document).find(".incomingCalls").each(function() {
        let nt2 = $(this).attr('data-time')
        // console.log('testing' + nowtime)

        if (nt2 == moment().subtract(35, 'seconds').format('d MMM Y H:m:s'))
            $(this).remove()
    });

    }
    setInterval(deleteCall, 1000);
</script>
@endpush
