<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
    cluster: "{{env('PUSHER_APP_CLUSTER')}}",
  });

  var channel = pusher.subscribe('call-modal');
  channel.bind('call-modal-event', function (data) {
    if (data.message.ext == '{{ auth()->user()->extension }}') {
      if (data.message.status == 'show') {
        $('#callingModal').data('historyId', data.message.historyId);
        $('#callingModal').modal('show');
      } else if (data.message.status == 'close') {
        $('#callingModal').modal('hide');
      }
    } else {
      $('#callingModal').modal('hide');
      $('#dialPadNumberModal').modal('hide');
    }
  });

  $(document).ready(function() {
      $.ajax({
          url: "{{ env('APP_URL_PATRA') }}/api/v2/dashboard",
          type: 'GET',
          success: function(response) {
            console.log(response);
            $('#waitingCall').text(response.data.call.status.waiting);
            $('#answeredCall').text(response.data.call.status.answered);
            $('#abandonedCall').text(response.data.call.status.abandoned);
            $('#avgTalkTimeCall').text(response.data.call.status.avg_talk_time);
            $('#waitingTimeCall').text(response.data.call.status.waiting_time);
          },
          error: function(error) {
            console.log(error);
          }
      });
  });
</script>