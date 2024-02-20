<div id="placeCall" class="position-fixed" style="right: 1%; z-index: 999999999999999999999999999;">
  <div class="card bg-white border pt-4 incomingCalls" id="forCopy" style="width: 200px; height: 260px; top: 30%; display: none;">
    <label style="position: absolute; left:0px; top:0; border-radius:0; text-transform: none; border-top-left-radius:0.5rem; border-bottom-right-radius:0.5rem" class="badge badge-xs bg-danger cekcb"><i class="fa fa-phone trin-trin"></i> Incoming Call</label>
    <p style="position: absolute; right:0px; top:0px;text-transform: none; border-radius:0;border-bottom-left-radius:0.5rem;" class="badge badge-xs bg-dark placeStatusCard"><i class="fa fa-tag"></i></p>
    <img src="{{ asset('admin/assets/img/avatars/default.png') }}" alt="" class="d-block rounded-circle mx-auto mt-2" height="95" width="95" id="uploadedAvatar">
    <div class="text-center mt-3">
        <span class="badge badge-xs bg-secondary placeNameCard" style="text-transform: capitalize; display:none"><i class="fa fa-user"></i></span><br>
        <small class="placePhoneCard">03892839289</small>
        <hr style="margin:0.7rem" />
        <a href="{{ url('/')}}/admin/ticket/create" class="btn btn-sm btn-success callBtn m-b" fdprocessedid="0qb71c"><i class="fa-solid fa-phone"></i> Answer</a>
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
<style>@keyframes trin{20%,26%,32%,38%,44%,50%,56%,62%,68%,74%,80%,from{transform:rotate3d(0,0,1,0deg)}23%,35%,47%,59%,71%{transform:rotate3d(0,0,1,15deg)}29%,41%,53%,65%,77%{transform:rotate3d(0,0,1,-15deg)}}.trin-trin{animation-name:trin;animation-duration:1.5s;animation-iteration-count:infinite;animation-timing-function:linear}</style>
@push('scripts')
<script>
    const ext = "{{auth()->user()->extension ?? ''}}"
    let arr = [];
    let arrCB = [];
    if (ext != '') {
        $(document).ready(function() {

            let searchParams = new URLSearchParams(window.location.search)

            var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
                cluster: "{{env('PUSHER_APP_CLUSTER')}}"
            });
            var channel = pusher.subscribe('incoming-call');
            console.log(channel)
            channel.bind('incoming-call-event', function (data) {
                let x = 0
                console.log(data);
                let fromNum = '';
                $.each( data.message, function( i, val ) {
                    if (val.from_number == "7002" || val.from_number == "7001") {
                        return true;
                    }
                    if ($.inArray(val.from_number, arr) == -1) {
                        arr[x] = val.from_number
                        x++
                    }
                    fromNum = (val.from_number).replace('+','')
                    if (val.call_type_text == 'Ringing') {
                        if ($(document).find('#placeCall').find('#phone-'+fromNum).length == 0 && ext != '' && val.to_number == ext) {
                            $.get( "{{url('/')}}/admin/call/cekCallBack/" + val.from_number, function( data ) {
                                if (data != '') {
                                    forClone.find('.cekcb').removeClass('bg-danger').addClass('bg-primary').html('<i class="fa fa-sign-out trin-trin"></i> Callback')
                                    forClone.find('.callBtn').removeClass('bg-success').addClass('bg-info').html('<i class="fa-solid fa-phone"></i> Do Callback')
                                }else{
                                    forClone.find('.cekcb').removeClass('bg-primary').addClass('bg-danger').html('<i class="fa fa-phone trin-trin"></i> Incoming Call')
                                    forClone.find('.callBtn').removeClass('bg-info').addClass('bg-success').html('<i class="fa-solid fa-phone"></i> Answer')
                                }
                            });
                            let matches = val.queue_name.match(/\b(\w)/g);
                            let acronym = matches.join('');
                            let forClone = $('#forCopy').clone()
                            forClone.attr('id', 'phone-' + fromNum)
                            forClone.attr('data-phone', val.from_number)
                            forClone.attr('data-time', moment().format('d MMM Y H:m:s'))
                            forClone.find('.placePhoneCard').text(val.from_number)
                            forClone.find('.place').text(val.from_number)
                            $.get( "{{url('/')}}/admin/ticket/contact/" + val.from_number, function( data ) {
                                // console.log('oi'+data);
                                if (data != '') {
                                    forClone.find('.placeNameCard').attr('style', 'text-transform: capitalize; display:').html('<i class="fa fa-user"></i> ' + data)
                                }
                            });
                            forClone.find('.placeStatusCard').html(`${forClone.find('.placeStatusCard').html()} ${acronym}`)
                            forClone.attr('style', 'width: 200px; height: 250px; top: 30%; margin-top: 10px; margin-right: 10px')
                            forClone.find('.callBtn').attr('href', (forClone.find('.callBtn').attr('href') + '?ticket_type=call&phone_number=' + (val.from_number).replace('+','')))
                            console.log($('#placeCall').append(forClone))
                        }
                    }
                    if (val.call_type_text == 'Connected' && val.rec == 'Start') {
                        $(document).find("#phone-"+ fromNum).remove()
                        rmvarray(val.from_number)
                    }
                    else{
                    }
                });
                if ($(document).find('#waitingCallStatistics').length > 0) {
                    $('#waitingCallStatistics').text(arr.length);
                }
            });

            var secondPusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
                cluster: "{{env('PUSHER_APP_CLUSTER')}}"
            });

            var second_channel = secondPusher.subscribe('post-call');
            console.log(second_channel);
            second_channel.bind('post-call-event', function (data) {
                let from = (data.message.from_no);
                let toNo = (data.message.to_no);
                // let caller = from.replace('Ext.', '')
                let caller = from

                let postFromNum = caller.replace('+','')
                let postToNum = toNo.replace('+','')
                $(document).find(".incomingCalls").each(function() {
                    let idInc = $(this).attr('id')
                    if (idInc == ('phone-' + postFromNum)) {
                        $(this).remove()
                        rmvarray(caller)
                    }
                });
                // console.log(searchParams.get('phone_number'));
                // console.log(postFromNum);

                if (searchParams.has('phone_number')) {
                    let hangupBtn = $(document).find('#hang-up-button');
                    if (hangupBtn.length > 0 && (searchParams.get('phone_number') == postFromNum || searchParams.get('phone_number') == postToNum)) {
                        if (hangupBtn.attr('data-normal') == '1') {
                            hangupBtn.trigger('click')
                        }
                        if ($(document).find('#dialPadNumberModal').is(':visible')) {
                            $(document).find('#dialPadNumberModal').find('#makePhoneCall').attr('disabled', true)
                            $(document).find('#dialPadNumberModal .modal-body').append(`<br>Status Phone : <label class="badge badge-xs bg-danger"><i class="fas fa-times"></i> Dead</label>`)
                        }
                        if ($(document).find('#callingModal').is(':visible')) {
                            $(document).find('#callingModal').find('.doTransferBtn').attr('disabled', true)
                            $(document).find('#callingModal').find('.cancelTransfer').attr('style', '')
                            $(document).find('#callingModal .modal-body').append(`<br>Status Phone : <label class="badge badge-xs bg-danger"><i class="fas fa-times"></i> Dead</label>`)
                        }
                    }
                }

                if ($(document).find('#waitingCallStatistics').length > 0) {
                    $('#waitingCallStatistics').text(arr.length);
                }

                if ( $(document).find('#answered').length > 0 ) {
                    callStatistics();
                    callHistories();
                }else{
                    console.log('no found callHistories func')
                }
            });
        });
    }

    function rmvarray(removeItem){
        arr = jQuery.grep(arr, function(value) {
            return value != removeItem;
        });
    }

    $(document).on( "click", ".callBtn", function() {
        const numAnsw = $(this).closest('#forCopy').attr('data-phone')
        rmvarray(numAnsw);
    })
</script>
@endpush
