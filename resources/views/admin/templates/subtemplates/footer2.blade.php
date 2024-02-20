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
    let arr = [];
    $(document).ready(function() {
        var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
            cluster: "{{env('PUSHER_APP_CLUSTER')}}"
        });
        let today = new Date();
        var channel = pusher.subscribe('incoming-call');

        channel.bind('incoming-call-event', function (data) {
            let caller = (data.message);
            let x = 0
            let fromNum = '';
            $.each( data.message, function( i, val ) {
                fromNum = (val.from_number).replace('+','')
                console.log(fromNum)
                if (val.from_number == "7002" || val.from_number == "7001") {
                    return true;
                }
                if ($.inArray(val.from_number, arr) == -1 && (val.from_number != ext || val.to_number != ext)) {
                    if (val.call_type_text == 'Connected' && val.rec == 'Stop') {
                        arr[x] = val.from_number
                        x++
                        if ($(document).find('#incomingCalls').find('#phone_tr_'+fromNum).length == 0) {
                            $('#incomingCalls').append(`<tr id="phone_tr_${fromNum}" data-status="waiting">
                                <td></td>
                                <td>${val.from_number}</td>
                                <td>${today}</td>
                                <td><label class="badge badge-xs bg-info"><i class="fas fa-refresh fa-spin"></i> Waiting</label></td>
                                <td>-</td>
                            </tr>`)
                        }
                    }
                }
                else{}
                if (val.call_type_text == 'Connected' && val.queue_nummer != null && val.rec == 'Start') {
                    if ($(document).find("#phone_tr_"+ fromNum).attr('data-status') == 'waiting') {
                        $(document).find("#phone_tr_"+ fromNum).remove()
                        rmvarray(val.from_number)
                    }
                    if ($(document).find('#incomingCalls').find('#phone_tr_'+fromNum).length == 0) {
                        $('#incomingCalls').append(`<tr id="phone_tr_${fromNum}">
                            <td></td>
                            <td>${val.from_number} - ${val.to_number}</td>
                            <td>${today}</td>
                            <td><label class="badge badge-xs bg-success"><i class="fas fa-phone"></i> Online</label></td>
                            <td>-</td>
                        </tr>`)
                    }
                }
            });
            if ($(document).find('#waitingCallStatistics').length > 0) {
                $('#waitingCallStatistics').text(arr.length);
            }
        })

        var secondPusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
            cluster: "{{env('PUSHER_APP_CLUSTER')}}"
        });

        var second_channel = secondPusher.subscribe('post-call');
        console.log(second_channel)

        second_channel.bind('post-call-event', function (data) {
            console.log('POST-call')
            console.log(data)
            let from = (data.message.from_no);
            let final_number = data.message.final_number;
            let caller = from
            console.log('runn-close')
            let postFromNum = caller.replace('+','')
            $(document).find("#incomingCalls tr").each(function() {
                let idTr = $(this).attr('id')
                if (idTr == ('phone_tr_' + postFromNum)) {
                    $(this).remove()
                    rmvarray(caller)
                }else if (idTr == ('phone_tr_' + data.message.from_no)){
                    $(this).remove()
                    rmvarray(caller)
                }else if (idTr == ('phone_tr_' + data.message.to_no) || idTr == ('phone_tr_9' + data.message.to_no) ){
                    $(this).remove()
                    rmvarray(caller)
                    rmvarray('9'+ data.message.to_no)
                    rmvarray(data.message.to_no)
                }

                if (idTr == ('phone_tr_' + data.message.final_number)){
                    $(this).remove()
                    rmvarray(final_number)
                    rmvarray(caller)
                    // $('#waitingCallStatistics').text(arr.length);
                }
            });

            const numFrmPage = $(document).find('#callingModal').find('#callingNumber').text();
            if( numFrmPage == data.message.from_no){
                console.log('test')
                $(document).find('#callingModal').find('.hangupCalling').trigger('click')
            }
            if(numFrmPage == data.message.to_no){
                console.log('done')
                $(document).find('#callingModal').find('.hangupCalling').trigger('click')
            }
            if(numFrmPage.substring(1) == data.message.to_no || numFrmPage.substring(1) == data.message.from_no){
                $(document).find('#callingModal').find('.hangupCalling').trigger('click')
            }

            $(document).find(".incomingCalls").each(function() {
                let idInc = $(this).attr('id')
                if (idInc == ('phone-' + caller)) {
                    $(this).remove()
                    rmvarray($(this).attr('data-phone'))
                }
            });
            if ($(document).find('#waitingCallStatistics').length > 0) {
                $('#waitingCallStatistics').text(arr.length);
            }

            if ( $(document).find('#answered').length > 0 ) {
                callStatistics();
                callHistories();
            }else{
                console.log('no found callHistories func')
            }
            rmvarray(caller)
            rmvarray(final_number)
        });

        function rmvarray(removeItem){
            arr = jQuery.grep(arr, function(value) {
                    return value != removeItem;
            });
        }
    });
</script>
@endpush
