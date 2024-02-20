<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
    cluster: "{{env('PUSHER_APP_CLUSTER')}}",
  });

  var channel = pusher.subscribe('call-modal');
  channel.bind('call-modal-event', function (data) {
    if (data.message.userExtension == '{{ auth()->user()->extension }}') {
      if (data.message.status == 'makecall') {
        callAjax(data.message.phoneNumber, data.message.userExtension, data.message.historyId, data.message.token);

        $('#callingModal').modal('show');
      } else if (data.message.status == 'transfer') {
        console.log(data.message);
        transferCallAjax(data.message.phoneNumber, data.message.userExtension, data.message.currentNumber, data.message.historyId, data.message.token);

        $('#callingModal').modal('show');
        console.log(data);
      } else if (data.message.status == 'transfer-dropext') {

        console.log(data);
      } else if (data.message.status == 'makecallv2') {
        callAjaxv2(data.message.phoneNumber, data.message.userExtension, data.message.historyId, data.message.token);

        console.log(data);
      } else if (data.message.status == 'close') {
        $('#callingModal').modal('hide');
        $('#dialPadNumberModal').modal('hide');
      }
    } else {
    //   $('#callingModal').modal('hide');
    //   $('#dialPadNumberModal').modal('hide');
    }
  });

  $(document).ready(function() {
      $.ajax({
          url: "{{ env('APP_URL_LOCAL_PATRA') }}/api/v2/dashboard",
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

  function callAjax(phoneNumber, userExtension, historyId, token) {
    $.ajax({
      url: '{{url("/")}}/admin/keren',
      type: 'GET',
      success: function (data) {
        let formData = new FormData();
        formData.append('phoneNumber', phoneNumber);
        formData.append('userExtension', userExtension);
        formData.append('historyId', historyId);
        formData.append('status', 'makecall');
        formData.append('_token', token);

        fetch('{{ route("admin.call.make") }}', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': token,
          },
        })
          .then(response => response.json())
          .then(data => {
            console.log(data.id);
            $(document).find('#callingModal').attr('data-historyId', data.id);
          })
          .catch(error => {
            console.error(error);
          });

        startTime = new Date();
        updateCallingTime();
      },
      error: function (error) {
        var formDataPusher = {
          ext: userExtension,
          status: 'close',
        };

        $.ajax({
          url: '{{ env('APP_URL_LOCAL_PATRA') }}/api/pusher/call-modal',
          type: 'POST',
          data: formDataPusher,
          success: function (data) {
            // channel.trigger('call-modal-event');
          },
          error: function (error) {
            console.log(error);
          },
        });
      },
    });
  }

  function callAjaxv2(phoneNumber, userExtension, historyId, token) {
    // $.ajax({
    //   url: '{{ env('APP_URL_LOCAL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + phoneNumber + '/soft',
    //   type: 'GET',
    //   success: function (data) {
    //     let formData = new FormData();
    //     formData.append('phoneNumber', phoneNumber);
    //     formData.append('userExtension', userExtension);
    //     formData.append('historyId', historyId);
    //     formData.append('status', 'makecall');
    //     formData.append('_token', token);

    //     fetch('{{ route("admin.call.make") }}', {
    //       method: 'POST',
    //       body: formData,
    //       headers: {
    //         'X-CSRF-TOKEN': token,
    //       },
    //     })
    //       .then(response => response.json())
    //       .then(data => {
    //         console.log(data.id);
    //         $(document).find('#callingModal').attr('data-historyId', data.id);
    //       })
    //       .catch(error => {
    //         console.error(error);
    //       });

        startTime = new Date();
        updateCallingTime();
    //   },
    //   error: function (error) {
    //     var formDataPusher = {
    //       ext: userExtension,
    //       status: 'close',
    //     };

    //     $.ajax({
    //       url: '{{ env('APP_URL_LOCAL_PATRA') }}/api/pusher/call-modal',
    //       type: 'POST',
    //       data: formDataPusher,
    //       success: function (data) {
    //         // channel.trigger('call-modal-event');
    //       },
    //       error: function (error) {
    //         console.log(error);
    //       },
    //     });
    //   },
    // });
  }

  function transferCallAjax(phoneNumber, userExtension, currentNumber, historyId, token) {
    console.log(phoneNumber);
    console.log(userExtension);
    console.log(currentNumber);
    console.log(historyId);
    console.log(token);

    $.ajax({
      url: '{{ env('APP_URL_LOCAL_PATRA') }}/api/v2/transfer/' + userExtension + '/' + phoneNumber,
      type: 'GET',
      success: function (data) {
        let formData = new FormData();
        formData.append('phoneNumber', userExtension);
        formData.append('userExtension', phoneNumber);
        formData.append('currentNumber', currentNumber);
        formData.append('historyId', historyId);
        formData.append('status', 'transfer');
        formData.append('_token', token);

        fetch('{{ route("admin.call.make") }}', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': token,
          },
        })
          .then(response => response.json())
          .then(data => {
            console.log(data);
          })
          .catch(error => {
            console.error(error);
          });

        startTime = new Date();
        updateCallingTime();
      },
      error: function (error) {
        var formDataPusher = {
          ext: userExtension,
          status: 'close',
        };

        $.ajax({
          url: '{{ env('APP_URL_LOCAL_PATRA') }}/api/pusher/call-modal',
          type: 'POST',
          data: formDataPusher,
          success: function (data) {
            // channel.trigger('call-modal-event');
          },
          error: function (error) {
            console.log(error);
          },
        });
      },
    });
  }
</script>
