<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script type="text/javascript">
  $('.delete').click(function(){
    Swal.fire({
      title: "Are you sure?",
      text: "Are you sure you want to delete this item?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, delete it",
      closeOnConfirm: false
    }).then((result) => {
      if(result.isConfirmed){
        Swal.fire({
          title:  'Deleted',
          text: 'You have successfully deleted',
          icon: 'success',
          confirmButtonText: 'OK',
        }).then((result2) => {
          if(result2.isConfirmed){
            $(this).closest("form").submit();
          }
        });
      }else if(result.dismiss === Swal.DismissReason.cancel){
        Swal.fire('Cancelled', 'Your action has been cancelled.', 'error');
      }
    });
  });

  document.addEventListener('DOMContentLoaded', function() {
        const deleteButtons = document.querySelectorAll('.deleteImage');

        deleteButtons.forEach(function(button) {
            button.addEventListener('click', function(event) {
                event.preventDefault();

                Swal.fire({
                    title: 'Are you sure?',
                    text: 'Do you really want to delete this image?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = event.target.href;
                    }
                });
            });
        });
    });
</script>

<script>
//     console.log('woi')
//     console.log(window.location.href.indexOf("/admin/call"));
//   if (window.location.href.indexOf("/admin/call") == -1){

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('process');
        var submitButton = document.getElementById('processConfirmation');

        form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to submit the form.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Process'
        }).then((result) => {
            if (result.isConfirmed) {
            form.submit();
            }
        });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('forwarding');
        var submitButton = document.getElementById('processConfirmation');

        form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to submit the form.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Forwarding'
        }).then((result) => {
            if (result.isConfirmed) {
            form.submit();
            }
        });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('assign-to');
        var submitButton = document.getElementById('processConfirmation');

        form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to submit the form.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Assign To'
        }).then((result) => {
            if (result.isConfirmed) {
            form.submit();
            }
        });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('done');
        var submitButton = document.getElementById('processConfirmation');

        form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to submit the form.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Done'
        }).then((result) => {
            if (result.isConfirmed) {
            form.submit();
            }
        });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('reopen');
        var submitButton = document.getElementById('processConfirmation');

        form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to submit the form.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Reopen'
        }).then((result) => {
            if (result.isConfirmed) {
            form.submit();
            }
        });
        });
    });

    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('closed');
        var submitButton = document.getElementById('processConfirmation');

        form.addEventListener('submit', function(event) {
        event.preventDefault();

        Swal.fire({
            title: 'Are you sure?',
            text: 'You are about to submit the form.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Close'
        }).then((result) => {
            if (result.isConfirmed) {
            form.submit();
            }
        });
        });
    });
//   }
</script>
