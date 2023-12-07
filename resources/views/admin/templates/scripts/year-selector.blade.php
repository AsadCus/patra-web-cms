<script src="{{ asset('admin/minimal-dropdown-year-selector/lib/year-select.js') }}"></script>

<script>
  $('#year-selector').yearselect({
    start: 1800,
    order:'DESC',
    displayAsValue: true,
  });
</script>