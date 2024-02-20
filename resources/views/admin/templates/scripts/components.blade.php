<script>
    function callStatistics() {
      $.ajax({
        url: "{{ env('APP_URL_LOCAL_PATRA') }}/api/v2/dashboard",
        type: 'GET',
        success: function(response) {
            console.log(response);
        //   $('#waitingCallStatistics').text(response.data.call.status.waiting);
        //   $('#answeredCallStatistics').text(response.data.call.status.answered);
        //   $('#abandonedCallStatistics').text(response.data.call.status.abandoned);
        //   $('#callbackCallStatistics').text(response.data.call.status.call_back);
          $('#avgTalkTimeCallStatistics').text(response.data.call.status.avg_talk_time);
          $('#waitingTimeCallStatistics').text(response.data.call.status.waiting_time);
        },
        error: function(error) {
          console.log(error);
        }
      });

      $.ajax({
          url: '/admin/call/count/answered',
          method: 'GET',
          success: function(data) {
            //   console.error(data);
              $('#answeredCallStatistics').html(data);
          },
          error: function(error) {
              console.error(error);
          }
      });

      $.ajax({
          url: '/admin/call/count/total',
          method: 'GET',
          success: function(data) {
            //   console.error(data);
              $('#totalCallStatistics').html(data);
          },
          error: function(error) {
              console.error(error);
          }
      });

      $.ajax({
          url: '/admin/call/count/outbound',
          method: 'GET',
          success: function(data) {
            //   console.error(data);
              $('#outboundCallStatistics').html(data);
          },
          error: function(error) {
              console.error(error);
          }
      });


      $.ajax({
          url: '/admin/call/count/callback',
          method: 'GET',
          success: function(data) {
            //   console.error(data);
              $('#callbackCallStatistics').html(data);
          },
          error: function(error) {
              console.error(error);
          }
      });

      $.ajax({
          url: '/admin/call/count/abandoned',
          method: 'GET',
          success: function(data) {
            //   console.error(data);
              $('#abandonedCallStatistics').html(data);
          },
          error: function(error) {
              console.error(error);
          }
      });

      $.ajax({
          url: '/admin/call/count/agent-busy',
          method: 'GET',
          success: function(data) {
            //   console.error(data);
            $('#agentBusyCallStatistics').html(data);
        },
          error: function(error) {
              console.error(error);
          }
      });

      $.ajax({
        url: '/admin/call/outbound',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#outboundCallStatisticHistories').html(data.html);
        },
        error: function(error) {
            console.error(error);
        }
      });

      $.ajax({
        url: '/admin/call/agent-busy',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#agentBusyCallStatisticHistories').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });

      $.ajax({
        url: '/admin/call/abandoned',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#abandonedCallStatisticHistories').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });

      $.ajax({
        url: '/admin/call/answered',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#answeredCallStatisticHistories').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });

      $.ajax({
        url: '/admin/call/callback',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#callbackCallStatisticHistories').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });
    }
    // setInterval(callStatistics, 5000);
    callStatistics();

    function callHistories() {
      $.ajax({
        url: '/admin/call/history/history',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#callHistory').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });

      $.ajax({
        url: '/admin/call/history/history-without-action',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#callHistoryWithoutAction').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });
    }
    // setInterval(callHistories, 7000);
    callHistories();

    function busyHistories() {

        $.ajax({
            url: '/admin/call/count/agent-busy',
            method: 'GET',
            success: function(data) {
                //   console.error(data);
                $('#agentBusyCallStatistics').html(data);
            },
            error: function(error) {
                console.error(error);
            }
        });

        $.ajax({
        url: '/admin/call/agent-busy',
        method: 'GET',
        dataType: 'json',
        success: function(data) {
          $('#agentBusyCallStatisticHistories').html(data.html);
        },
        error: function(error) {
          console.error(error);
        }
      });
    }
    if ($(document).find('#agentBusyCallStatistics').length > 0) {
        setInterval(busyHistories, 7000);
    }

</script>
