@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Driver
    @if(auth()->user()->hasPermission('driver-create'))
    <a href="{{ route('admin.driver.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Driver</a>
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
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Gender</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $user)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $user->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $user->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $user->phone_number ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $user->gender ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($user->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') ?? '-' }}</td>
              <td>
                <a href="{{ route('admin.driver.post-verification', $user->id) }}" class="btn btn-danger" id="verification">Verification</a>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script type="text/javascript">
    $(document).ready(function () {
      $('#verification').click(function (event) {
        event.preventDefault();

        var clickedLink = $(this);

        Swal.fire({
          title: "Are you sure?",
          text: "Apakah anda yakin ingin memverifikasi email ini?",
          icon: "warning",
          showCancelButton: true,
          confirmButtonClass: "btn-danger",
          confirmButtonText: "Yes",
          closeOnConfirm: false
        }).then((result) => {
          if (result.isConfirmed) {
            window.location.href = clickedLink.attr('href');

            Swal.fire(
              'Success',
              'Email berhasil terverifikasi',
              'success',
            );
          }
        });
      });
    });
  </script>
@endpush
