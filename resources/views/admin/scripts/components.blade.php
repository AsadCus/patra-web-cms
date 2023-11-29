<script>
$(document).ready(function () {
    function updateTable() {
        $.ajax({
            url: '/admin/call/history/history',
            method: 'GET',
            dataType: 'json',
            success: function(data) {
                $('#callHistoryTable').html(data.html);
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
                $('#callbackHistoryTable').html(data.html);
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
                $('#outboundTable').html(data.html);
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
                $('#agentBusyTable').html(data.html);
            },
            error: function(error) {
                console.error(error);
            }
        });
    }

    setInterval(updateTable, 5000);

    updateTable();

    function updateCall() {
        $.ajax({
            url: '/admin/call/count/total',
            method: 'GET',
            success: function(data) {
                console.error(data);
                $('#totalCall').html(data);
            },
            error: function(error) {
                console.error(error);
            }
        });

        $.ajax({
            url: '/admin/call/count/callback',
            method: 'GET',
            success: function(data) {
                console.error(data);
                $('#callbackCall').html(data);
            },
            error: function(error) {
                console.error(error);
            }
        });

        $.ajax({
            url: '/admin/call/count/outbound',
            method: 'GET',
            success: function(data) {
                console.error(data);
                $('#outboundCall').html(data);
            },
            error: function(error) {
                console.error(error);
            }
        });

        $.ajax({
            url: '/admin/call/count/agent-busy',
            method: 'GET',
            success: function(data) {
                console.error(data);
                $('#agentBusyCall').html(data);
            },
            error: function(error) {
                console.error(error);
            }
        });
    }

    setInterval(updateCall, 5000);

    updateCall();
  });
</script>