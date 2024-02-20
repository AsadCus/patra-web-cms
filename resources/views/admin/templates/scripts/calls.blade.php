<script>
  let userExtension = '{{ auth()->user()->extension }}';
  let currentNumber = '';
  let urlPhoneAjax = '';

  if (window.location.href.indexOf("operator.par.co.id") > -1) {
      urlPhoneAjax = "{{ env('APP_URL_LOCAL_PATRA')}}"
    }else{
      urlPhoneAjax = "{{ env('APP_URL_LOCALIP_PATRA')}}"
  }

  function appendToInput(value) {
    document.getElementById('inputPhoneNumber').value += value;
  }

  function removeLastDigit() {
    let currentInput = document.getElementById('inputPhoneNumber').value;
    document.getElementById('inputPhoneNumber').value = currentInput.slice(0, -1);
  }

  function updateModalPhoneNumber(phoneNumber) {
    var numericPart = phoneNumber.replace(/\D/g, '');
    $('#modalPhoneNumber').val(numericPart);
  }

  function openDialPadNumberModal(event) {
    document.getElementById('inputPhoneNumber').value = '';

    let status = event.target.getAttribute('data-status');
    let historyId = $('#callingModal').attr('data-historyId');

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

  function makePhoneCall(value, stat='makecall') {
    let phoneNumber = value;
    let token = $("meta[name='csrf-token']").attr("content");
    $('#dialPadNumberModal').modal('hide');

    if (phoneNumber.trim() !== '') {
      document.getElementById('callingModal').querySelector('#callingNumber').innerText = phoneNumber;

      $.ajax({
        url: '/admin/contact/name',
        dataType: 'json',
        data: {
          term: phoneNumber,
        },
        success: function(data) {
        response(data);
        console.log(data);
        }
      });

      var formDataPusher = {
        userExtension: userExtension,
        phoneNumber: phoneNumber,
        historyId: null,
        status: stat,
        token: token,
      };
        $('#callingModal').modal('show');
      $.ajax({
          url: urlPhoneAjax + '/api/v2/makecall/' + userExtension + '/' + phoneNumber + '/soft',
          type: 'GET',
          success: function (data) {
            if (stat == 'makecall') {
                $.ajax({
                  url: urlPhoneAjax + '/api/pusher/call-modal',
                  type: 'POST',
                  data: formDataPusher,
                  success: function (data) {
                  },
                  error: function (error) {
                    console.log(error);
                  }
                });
            }
          }
      })

    } else {
      var formDataPusher = {
        ext: userExtension,
        status: 'close',
      };

      $.ajax({
        url: urlPhoneAjax + '/api/pusher/call-modal',
        type: 'POST',
        data: formDataPusher,
        success: function (data) {
        //   channel.trigger('call-modal-event', {
        //       message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
        //   });
        },
        error: function (error) {
          console.log(error);
        }
      });
    }
    // $('#dialPadNumberModal').find('#dialPhoneButton').attr('disabled', true);

  }

  function transferCalling(value){
    let currentId = $(document).find('#callingModal').attr('data-historyId')
    document.getElementById('inputPhoneNumber').value = '';
    let token = $("meta[name='csrf-token']").attr("content");
    let phoneNumber = value;
    $('#dialPadNumberModal').modal('hide');

    // if(phoneNumber.substr(0, 2) == '08' || phoneNumber.substr(0, 2) == '+6' || phoneNumber.substr(0, 2) == '02'){

    // }else{
    //     if (phoneNumber.trim() !== '') {
            if ($(document).find('#hang-up-button').length > 0) {
                let searchParams = new URLSearchParams(window.location.search)
                currentNumber = searchParams.get('phone_number')

            }else{
                currentNumber = document.getElementById('callingModal').querySelector('#callingNumber').innerText;
            }

        //   var formDataPusher = {
        //     status: 'transfer-dropext',
        //     userExtension: phoneNumber,
        //     phoneNumber: userExtension,
        //     currentNumber: currentNumber,
        //     historyId: currentId ?? null,
        //     token: token,
        //   };

        // //   console.log(formDataPusher);

        //   $.ajax({
        //     url: urlPhoneAjax + '/api/pusher/call-modal',
        //     type: 'POST',
        //     data: formDataPusher,
        //     success: function (data) {
        //     //   channel.trigger('call-modal-event');
        //     },
        //     error: function (error) {
        //       console.log(error);
        //     }
        //   });
        // } else {
        //   var formDataPusher = {
        //     ext: userExtension,
        //     status: 'close',
        //   };

        //   $.ajax({
        //     url: urlPhoneAjax + '/api/pusher/call-modal',
        //     type: 'POST',
        //     data: formDataPusher,
        //     success: function (data) {
        //       channel.trigger('call-modal-event', {
        //           message: 'Lorem ipsum dolor sit amet consectetur adipiscing elit praesent, nibh ante sociis rhoncus cursus'
        //       });
        //     },
        //     error: function (error) {
        //       console.log(error);
        //     }
        //   });
    //     }
    // }

    // if(phoneNumber.substr(0, 2) == '08' || phoneNumber.substr(0, 2) == '+6' || phoneNumber.substr(0, 2) == '02'){


    var formDataPusher = {
        status: 'transfer',
        userExtension: userExtension,
        phoneNumber: phoneNumber,
        currentNumber: currentNumber,
        historyId: currentId ?? null,
        token: token,
        };

    $.ajax({
        // url: urlPhoneAjax + '/api/v2/transfer/' + userExtension + '/' + phoneNumber,
        url: urlPhoneAjax + '/api/v2/transfer-custom',
        type: 'POST',
        data: formDataPusher,
        success: function () {
            $('#callingModal').modal('hide');

        },
        error: function (error) {
        },

    });

    if ($(document).find('#hang-up-button').length > 0) {
        $(document).find('#hang-up-button').attr('disabled', true)
        $(document).find('#transfer').attr('disabled', true)
        // Update the status text to "Stopped" and change the class to "btn-danger"
        $("#status").text("Stopped").removeClass("btn-success").addClass("btn-danger");
        $(document).find('#countdown').attr('id', 'countdown-disabled');
    }

  }

  function showCallingModal(phoneNumber, historyId) {
    let token = $("meta[name='csrf-token']").attr("content");
    document.getElementById('callingNumber').innerText = phoneNumber;

    var formDataPusher = {
      userExtension: userExtension,
      phoneNumber: phoneNumber,
      historyId: historyId,
      status: 'makecall',
      token: token,
    };

    $.ajax({
      url: urlPhoneAjax + '/api/pusher/call-modal',
      type: 'POST',
      data: formDataPusher,
      success: function (data) {
        // channel.trigger('call-modal-event');
      },
      error: function (error) {
        console.log(error);
      }
    });
  }

  function hangupCalling(doTransTo = 0){
    let token = $("meta[name='csrf-token']").attr("content");

    $.ajax({
      url: urlPhoneAjax + '/api/v2/drop/' + userExtension,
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
          url: urlPhoneAjax + '/api/pusher/call-modal',
          type: 'POST',
          data: formDataPusher,
          success: function (data) {
            // channel.trigger('call-modal-event');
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

    if (doTransTo == 1) {
        console.log('test')
        let currentId = $(document).find('#callingModal').attr('data-historyId')
        let token = $("meta[name='csrf-token']").attr("content");
        let phoneNumber =$(document).find('#inputPhoneNumber').val();
        let phoneNo = '';
        if ($(document).find('#phoneNumber').length > 0) {
            phoneNo = $(document).find('#phoneNumber').val();
        }else{
            phoneNo = $(document).find('input[name="phone_number"]').val();
        }
        let phoneNoClear = phoneNo.replace('+','')
        $('#dialPadNumberModal').modal('hide');

        $.ajax({
        url: urlPhoneAjax + "/api/v2/unparkv2/"+ userExtension +"/" + phoneNoClear,
        type: 'GET',
        data: {},
        success: function (response) {
            $.ajax({
                url: urlPhoneAjax + '/api/v2/transfer-custom',
                type: 'POST',
                data: formDataPusher,
                success: function () {
                console.log('test3')

                    $(document).find('#callingModal').modal('hide');
                    if ($(document).find('#hang-up-button').length > 0) {
                        $(document).find('#hang-up-button').attr('disabled', true)
                        $(document).find('#transfer').attr('disabled', true)
                        // Update the status text to "Stopped" and change the class to "btn-danger"
                        $("#status").text("Stopped").removeClass("btn-success").addClass("btn-danger");
                        $(document).find('#countdown').attr('id', 'countdown-disabled');
                    }

                },
                error: function (error) {
                },

            });
        },
        error: function (error) {
            alert('Terjadi Kesalahan')
        }
        });

        if ($(document).find('#hang-up-button').length > 0) {
            let searchParams = new URLSearchParams(window.location.search)
            currentNumber = searchParams.get('phone_number')

        }else{
            currentNumber = document.getElementById('callingModal').querySelector('#callingNumber').innerText;
        }

        var formDataPusher = {
            status: 'transfer',
            userExtension: userExtension,
            phoneNumber: phoneNumber,
            currentNumber: currentNumber,
            historyId: currentId ?? null,
            token: token,
        };


    }
    $('#callingModal').modal('hide');
    $('#dialPadNumberModal').modal('hide');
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
