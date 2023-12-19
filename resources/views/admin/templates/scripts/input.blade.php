<script>
  $(document).ready(function() {
    $('.phoneNumber').on('input', function() {
      $(this).val($(this).val().replace(/\D/g, ''));
    });
  });
</script>
