<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">

<style>
  .ui-datepicker-year {
    display: none;
  }
</style>

<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js" defer></script>

<script>
  $(() => {
    $( "#datepicker" ).datepicker({
      minDate: new Date((new Date()).getFullYear(), 0, 1),
      maxDate: new Date((new Date()).getFullYear(), 11, 31),
      hideIfNoPrevNext: true,
      dateFormat: 'mm/dd'
    });
  });
</script>
