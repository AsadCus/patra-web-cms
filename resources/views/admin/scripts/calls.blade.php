<script>
  let userExtension = '{{ auth()->user()->extension }}';
  let currentNumber = '';

  function appendToInput(value) {
    document.getElementById('inputPhoneNumber').value += value;
  }

  function removeLastDigit() {
    let currentInput = document.getElementById('inputPhoneNumber').value;
    document.getElementById('inputPhoneNumber').value = currentInput.slice(0, -1);
  }

  document.addEventListener('DOMContentLoaded', function() {
    var modalPhoneNumberInput = document.getElementById('modalPhoneNumber');
    var addContactButtons = document.querySelectorAll('#addContactButton');

    addContactButtons.forEach(function(button) {
      button.addEventListener('click', function() {
        var phoneNumber = button.getAttribute('data-phone-number');
        modalPhoneNumberInput.value = phoneNumber;
      });
    });
  });

  function openDialPadNumberModal(event) {
    document.getElementById('inputPhoneNumber').value = '';
    
    let status = event.target.getAttribute('data-status');
    let historyId = $('#callingModal').data('historyId');
    
    if (status === 'makecall') {
      $('#dialPadNumberModal').modal('show');

      document.getElementById('dialPhoneButton').setAttribute('onclick', 'makePhoneCall(document.getElementById(\'inputPhoneNumber\').value);');

      $(document).ready(function() {
        $("#inputPhoneNumber").autocomplete({
          source: function(request, response) {
            $.ajax({
              url: '/admin/contact/get-contact',
              dataType: 'json',
              data: {
                term: request.term
              },
              success: function(data) {
                response(data);
                console.log(data);
              }
            });
          },
          minLength: 2,
          appendTo: "#dialPadNumberModal",
          zIndex: 99999999999999999999999,
          select: function(event, ui) {
            var confirmMessage = "Are you sure you want to select " + ui.item.label + "?";
            if (confirm(confirmMessage)) {
              makePhoneCall(ui.item.value);
            }
          },
          open: function() {
            $(".ui-autocomplete").css("max-height", "200px").css("overflow-y", "auto");
          },
          close: function() {
            $(".ui-autocomplete").css("max-height", "none").css("overflow-y", "visible");
          }
        }).data("ui-autocomplete")._renderItem = function(ul, item) {
          return $("<li>")
            .append("<div>" + item.label + "<br>" + item.value + "</div>")
            .appendTo(ul);
        };
      });
    } else if (status === 'transfer') {
      document.getElementById('inputPhoneNumber').value = '';

      $('#dialPadNumberModal').modal('show');
      $('#dialPadNumberModal').css('z-index', 999999);
      $('#callingModal').css('z-index', 99999);
      
      if (historyId) {
        document.getElementById('dialPhoneButton').setAttribute('onclick', 'transferCalling(document.getElementById(\'inputPhoneNumber\').value, ' + historyId + ');');
      } else {
          document.getElementById('dialPhoneButton').setAttribute('onclick', 'transferCalling(document.getElementById(\'inputPhoneNumber\').value);');
      }

      $(document).ready(function() {
        $("#inputPhoneNumber").autocomplete({
          source: function(request, response) {
            $.ajax({
              url: '/admin/contact/get-contact',
              dataType: 'json',
              data: {
                term: request.term
              },
              success: function(data) {
                response(data);
                console.log(data);
              }
            });
          },
          minLength: 2,
          appendTo: "#dialPadNumberModal",
          zIndex: 99999999999999999999999,
          select: function(event, ui) {
            var confirmMessage = "Are you sure you want to select " + ui.item.label + "?";
            if (confirm(confirmMessage)) {
              transferCalling(ui.item.value);
            }
          },
          open: function() {
            $(".ui-autocomplete").css("max-height", "200px").css("overflow-y", "auto");
          },
          close: function() {
            $(".ui-autocomplete").css("max-height", "none").css("overflow-y", "visible");
          }
        }).data("ui-autocomplete")._renderItem = function(ul, item) {
          return $("<li>")
            .append("<div>" + item.label + "<br>" + item.value + "</div>")
            .appendTo(ul);
        };
      });
    } else {
      document.getElementById('inputPhoneNumber').value = '';
    }
  }
  
  function makePhoneCall(value) {
    let phoneNumber = value;
    let token   = $("meta[name='csrf-token']").attr("content");
    $('#dialPadNumberModal').modal('hide');
    
    if (phoneNumber.trim() !== '') {
      document.getElementById('callingModal').querySelector('#callingNumber').innerText = phoneNumber;

      var formDataPusher = {
        ext: userExtension,
        historyId: historyId,
        status: 'show',
      };

      $.ajax({
        url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
        type: 'POST',
        data: formDataPusher,
        success: function (data) {
          channel.trigger('call-modal-event', {
              message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
          });

          $.ajax({
            url: '{{ env('APP_URL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + phoneNumber + '/soft',
            type: 'GET',
            success: function (data) {
              let formData = new FormData();
              formData.append('phoneNumber', phoneNumber);
              formData.append('userExtension', userExtension);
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
                url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
                type: 'POST',
                data: formDataPusher,
                success: function (data) {
                  channel.trigger('call-modal-event', {
                      message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
                  });
                },
                error: function (error) {
                  console.log(error);
                }
              });
            }
          });
        },
        error: function (error) {
          console.log(error);
        }
      });
    } else {
      var formDataPusher = {
        ext: userExtension,
        status: 'close',
      };

      $.ajax({
        url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
        type: 'POST',
        data: formDataPusher,
        success: function (data) {
          channel.trigger('call-modal-event', {
              message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
          });
        },
        error: function (error) {
          console.log(error);
        }
      });
    }
  }

  function transferCalling(value, historyId){
    document.getElementById('inputPhoneNumber').value = '';
    let token   = $("meta[name='csrf-token']").attr("content");
    let phoneNumber = value;
    $('#dialPadNumberModal').modal('hide');
    
    if (phoneNumber.trim() !== '') {
      currentNumber = document.getElementById('callingModal').querySelector('#callingNumber').innerText;

      var formDataPusher = {
        ext: phoneNumber,
        historyId: historyId,
        status: 'show',
      };

      $.ajax({
        url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
        type: 'POST',
        data: formDataPusher,
        success: function (data) {
          channel.trigger('call-modal-event', {
              message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
          });

          $.ajax({
            url: '{{ env('APP_URL_PATRA') }}/api/v2/transfer/' + userExtension + '/' + phoneNumber,
            type: 'GET',
            success: function (data) {
              let formData = new FormData();
              formData.append('currentNumber', currentNumber);
              formData.append('phoneNumber', phoneNumber);
              formData.append('userExtension', userExtension);
              formData.append('refId', historyId);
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
                url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
                type: 'POST',
                data: formDataPusher,
                success: function (data) {
                  channel.trigger('call-modal-event', {
                      message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
                  });
                },
                error: function (error) {
                  console.log(error);
                }
              });
            }
          });
        },
        error: function (error) {
          console.log(error);
        }
      });
    } else {
      var formDataPusher = {
        ext: userExtension,
        status: 'close',
      };

      $.ajax({
        url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
        type: 'POST',
        data: formDataPusher,
        success: function (data) {
          channel.trigger('call-modal-event', {
              message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
          });
        },
        error: function (error) {
          console.log(error);
        }
      });
    }
  }

  function showCallingModal(callingNumber, historyId) {
    document.getElementById('callingNumber').innerText = callingNumber;
    let token = $("meta[name='csrf-token']").attr("content");

    var formDataPusher = {
      ext: userExtension,
      historyId: historyId,
      status: 'show',
    };

    $.ajax({
      url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
      type: 'POST',
      data: formDataPusher,
      success: function (data) {
        channel.trigger('call-modal-event', {
            message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
        });

        $.ajax({
          url: '{{ env('APP_URL_PATRA') }}/api/v2/makecall/' + userExtension + '/' + callingNumber + '/soft',
          type: 'GET',
          success: function (data) {
            let formData = new FormData();
            formData.append('phoneNumber', callingNumber);
            formData.append('userExtension', userExtension);
            formData.append('refId', historyId);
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
              url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
              type: 'POST',
              data: formDataPusher,
              success: function (data) {
                channel.trigger('call-modal-event', {
                    message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
                });
              },
              error: function (error) {
                console.log(error);
              }
            });
          }
        });
      },
      error: function (error) {
        console.log(error);
      }
    });
  }

  function hangupCalling(){
    let token = $("meta[name='csrf-token']").attr("content");
    
    $.ajax({
      url: '{{ env('APP_URL_PATRA') }}/api/v2/drop/' + userExtension,
      type: 'GET',
      success: function (data) {
        let formData = new FormData();
        formData.append('userExtension', userExtension);
        formData.append('_token', token);
    
        fetch('{{ route("admin.call.hangup") }}', {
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
    
        var formDataPusher = {
          ext: userExtension,
          status: 'close',
        };

        $.ajax({
          url: '{{ env('APP_URL_PATRA') }}/api/pusher/call-modal',
          type: 'POST',
          data: formDataPusher,
          success: function (data) {
            channel.trigger('call-modal-event', {
                message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
            });
          },
          error: function (error) {
            console.log(error);
          }
        });
      },
      error: function (error) {
          console.error(error);
      }
    });
  }

  function updateCallingTime() {
    let currentTime = new Date();

    let elapsedTime = new Date(currentTime - startTime);

    let formattedTime =
      ('0' + elapsedTime.getUTCHours()).slice(-2) + ':' +
      ('0' + elapsedTime.getUTCMinutes()).slice(-2) + ':' +
      ('0' + elapsedTime.getUTCSeconds()).slice(-2);

    document.getElementById('callingModal').querySelector('#callingTime').innerText = formattedTime;

    setTimeout(updateCallingTime, 1000);
  }
</script>