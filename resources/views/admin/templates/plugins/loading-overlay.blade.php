<script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>

<script type="text/javascript">
  $(document).ready( function () {
    $('form').on('submit', function() {
      $.LoadingOverlay("show");
  
      setTimeout(function(){
          $.LoadingOverlay("hide");
      }, 100000);
    });
  });
</script>