<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
    cluster: "{{env('PUSHER_APP_CLUSTER')}}",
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