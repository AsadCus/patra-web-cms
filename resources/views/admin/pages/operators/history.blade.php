@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.datatable')
  @include('admin.templates.plugins.sweetalert')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Operator History</h4>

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
            <th>Activity</th>
            <th>Status</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
          @foreach($operators as $operator)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $operator->user->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $operator->user->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">
                <span class="badge bg-{{ $operator->label->color ?? 'secondary' }}">{{ $operator->label->label ?? 'Offline' }}</span>
              </td>
              <td class="text-truncate" style="max-width: 300px;">
                @if($operator->status == 1)
                  <span class="badge bg-primary">Login</span>
                @elseif($operator->status == 0)
                  <span class="badge bg-danger">Logout</span>
                @endif
              </td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($operator->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
