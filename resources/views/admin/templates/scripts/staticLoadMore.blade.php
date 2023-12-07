<script src="{{ asset('admin/static-load-more/jquery.simpleLoadMore.min.js') }}"></script>
<script>
  $('#outboundCallStatisticHistoriesLoadMore').simpleLoadMore({
    item: 'tr',
    count: 1,
    btnHTML: '<a href="#" class="load-more__btn">View More <i class="fas fa-angle-down"></i></a>',
  });
</script>
