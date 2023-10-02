<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10"></script>

<script type="text/javascript">
  $('.delete').click(function(){
    Swal.fire({
      title: "Are you sure?",
      text: "Lorem ipsum, dolor sit amet consectetur adipisicing elit. Natus amet dolore ex saepe incidunt accusamus distinctio voluptatum esse recusandae. Beatae dicta tempora culpa libero suscipit quam vero ad, corporis soluta.",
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
</script>