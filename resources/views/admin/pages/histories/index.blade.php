@extends('admin.templates.pages2')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Caller
    @if(auth()->user()->hasPermission('caller-create'))
    <a href="{{ route('admin.caller.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add</a>
    @endif
  </h4>

  @if(Session::get('success'))
    <div class="alert alert-primary" role="alert">
      {{ Session::get('success') }}
    </div>
  @endif

  @if(Session::get('error'))
    <div class="alert alert-danger" role="alert">
      {{ Session::get('error') }}
    </div>
  @endif

  <div class="card">
    <div class="text-nowrap p-4">
      <table class="table row-border hover compact datatable" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Status</th>
            <th>Priority</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="tbodyWaiting">
        </tbody>
    </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
  <script>
    $(document).ready(function() {
      $.ajax({
          url: "{{ env("APP_URL_PATRA") }}/api/v2/dashboard",
          type: 'GET',
          success: function(response) {
            console.log(response);
            /* -------------------------------------------------------------------------- */
            /*                               call histories                               */
            /* -------------------------------------------------------------------------- */
            $('#listCall').empty();
            var maxDisplayedItems = 10;

            response.data.call.data.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#listCall').append(row);
            });
          },
          error: function(error) {
            console.log(error);
          }
      });
  });
  </script>
@endpush