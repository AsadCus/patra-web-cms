@extends('admin.templates.pages')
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
            <th>Name</th>
            <th>Email</th>
            <th>Phone Number</th>
            <th>Gender</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($callers as $caller)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->phone_number ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->gender ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($caller->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              <td>
                @if(auth()->user()->hasPermission('caller-index'))
                    <a href="{{ route('admin.caller.show', $caller->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- /* ---------------------------- caller ---------------------------- */ --}}
@foreach($callers as $caller)
<div class="modal fade" id="basicModal{{ $caller->id }}" tabindex="-1" style="padding-left: 0px;" aria-modal="true" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Caller</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table style="width: 100%;">
          <tbody>
            @if($caller)
              <tr>
                <td class="align-top" style="width: 25%;">Added By:</td>
                <td>{{ $caller->addedBy->role->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Forwarding To:</td>
                <td>
                  @if($caller->division_id)<span>{{ $caller->division->name ?? '-' }}</span>@endif
                  @if($caller->user_id)- <span>{{ $caller->user->name ?? '-' }}</span>@endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Time In:</td>
                <td>{{ \Carbon\Carbon::parse($caller->time_in)->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Time Out:</td>
                <td>{{ \Carbon\Carbon::parse($caller->time_out)->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Notes:</td>
                <td>{{ $caller->notes ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Read By:</td>
                <td>{{ \Carbon\Carbon::parse($caller->read_by)->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ $caller->created_at ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ $caller->updated_at ?? '-' }}</td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endforeach
@endsection