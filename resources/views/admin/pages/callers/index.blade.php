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
            <th>Phone Number</th>
            <th>Name</th>
            <th>Email</th>
            <th>Gender</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($callersGroupByPhoneNumbers as $caller)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $loop->iteration }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->phone_number ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ $caller->email ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 300px;">
                @if($caller->gender == 'men')
                    Men
                @elseif($caller->gender == 'women')
                    Women
                @else
                    -
                @endif
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($caller->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              <td>
                @if(auth()->user()->hasPermission('caller-index'))
                    <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal{{ $caller->id }}"><i class="fa-solid fa-eye"></i></button>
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
@foreach($callersGroupByPhoneNumbers as $caller)
<div class="modal fade" id="basicModal{{ $caller->id }}" tabindex="-1" style="padding-left: 0px;" aria-modal="true" role="dialog">
  <div class="modal-dialog modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">Caller</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="row">
          <div class="col-md-6">
            <table style="width: 100%;" class="mb-5">
              <tbody>
                @if($caller)
                  <tr>
                    <td class="align-top" style="width: 25%;"><i class="fa-solid fa-user"></i> Identity:</td>
                    <td><div class="fw-bold">{{ $caller->phone_number ?? '-' }} - {{ $caller->name ?? '-' }}</div></td>
                  </tr>
                  <tr>
                    <td class="align-top" style="width: 25%;"><i class="fa-solid fa-envelope"></i> Email:</td>
                    <td>
                      @foreach ($callers->where('phone_number', $caller->phone_number) as $callerEmail)
                        {{ $callerEmail->email }}<br>
                      @endforeach
                    </td>
                  </tr>
                  <tr>
                    <td class="align-top" style="width: 25%;"><i class="fa-solid fa-tag"></i> Gender:</td>
                    <td>
                      @if($caller->gender == 'men')
                        Men
                      @elseif($caller->gender == 'women')
                        Women
                      @else
                        -
                      @endif
                    </td>
                  </tr>
                @endif
              </tbody>
            </table>
          </div>
          <div class="col-md-6">
            <div class="d-flex mb-3">
              <div class="flex-shrink-0">
                <img src="{{ asset('admin/assets/img/icons/brands/facebook.png') }}" alt="facebook" class="me-3" height="30">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-8 col-sm-7 mb-sm-0 mb-2">
                  <h6 class="mb-0">Facebook</h6>
                  <small class="text-muted">facebook.com/zuck</small>
                </div>
                <div class="col-4 col-sm-5 text-end">
                  <a href="https://web.facebook.com/zuck/" target="_blank" class="btn btn-icon btn-outline-secondary">
                    <i class="bx bx-link-alt"></i>
                  </a>
                </div>
              </div>
            </div>
            <div class="d-flex mb-3">
              <div class="flex-shrink-0">
                <img src="{{ asset('admin/assets/img/icons/brands/instagram.png') }}" alt="instagram" class="me-3" height="30">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-8 col-sm-7 mb-sm-0 mb-2">
                  <h6 class="mb-0">instagram</h6>
                  <small class="text-muted">@zuck</small>
                </div>
                <div class="col-4 col-sm-5 text-end">
                  <a href="https://www.instagram.com/zuck/" target="_blank" class="btn btn-icon btn-outline-secondary">
                    <i class="bx bx-link-alt"></i>
                  </a>
                </div>
              </div>
            </div>
            <div class="d-flex mb-3">
              <div class="flex-shrink-0">
                <img src="{{ asset('admin/assets/img/icons/brands/whatsapp.png') }}" alt="whatsapp" class="me-3" height="30">
              </div>
              <div class="flex-grow-1 row">
                <div class="col-8 col-sm-7 mb-sm-0 mb-2">
                  <h6 class="mb-0">WhatsApp</h6>
                  <small class="text-muted">081290573256</small>
                </div>
                <div class="col-4 col-sm-5 text-end">
                  <a href="https://web.whatsapp.com/" target="_blank" class="btn btn-icon btn-outline-secondary">
                    <i class="bx bx-link-alt"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
        <table class="table row-border hover compact datatable" style="width: 100%;">
            <thead>
              <tr>
                <th>No.</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Channel</th>
                <th>Category</th>
                <th>Ticket Code</th>
                <th>Subject</th>
                <th>Target time</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($tickets as $ticket)
                @if($caller->phone_number == $ticket->pemohon->phone_number)
                  @php
                    $latestHistory = $ticket->ticketHistories->where('status', 1)->last();
                    $activityId = $latestHistory ? $latestHistory->activity_id : null;
                  @endphp
                  <tr class="
                    @if (in_array(auth()->user()->role_id, [1, 2, 3]))
                      @if ($ticket->ticketHistories->last() && 
                        $ticket->ticketHistories->last()->status == 1 && 
                        is_null($ticket->ticketHistories->last()->read_by)) table-active
                      @endif
                    @elseif (auth()->user()->division_id == $ticket->ticketHistories->last()->division_id &&
                      is_null($ticket->ticketHistories->last()->read_by) &&
                      $ticket->ticketHistories->last()->status == 1 && 
                      $ticket->ticketHistories->last()->activity_id == 2) table-active
                    @endif
                  ">
                    <td class="text-truncate" style="max-width: 200px;">{{ $loop->iteration }}</td>
                    <td>
                      @if($activityId === 1)
                        <span class="badge bg-primary">Open</span>
                      @elseif($activityId === 2)
                      <div class="text-center">
                        <span class="badge bg-info">
                          <span>Forwarding</span>
                          <br>
                          <small>
                            @if ($ticket->ticketHistories->last()->user_id !== null)
                              to {{ $ticket->ticketHistories->last()->user->name }}
                            @elseif ($ticket->ticketHistories->last()->division_id !== null)
                              to {{ $ticket->ticketHistories->last()->division->name }}
                            @endif
                          </small>
                        </span>
                      </div>
                      @elseif($activityId === 3)
                        <span class="badge bg-warning">Process</span>
                      @elseif($activityId === 4)
                        <span class="badge bg-success">Done</span>
                      @elseif($activityId === 5)
                        <span class="badge bg-secondary">Closed</span>
                      @elseif($activityId === 6)
                        <span class="badge bg-danger">Re-Open</span>
                      @endif
                    </td>
                    <td>
                      @if($ticket->category->priority_id == 1)
                        <span class="badge bg-success">Low</span>
                      @elseif($ticket->category->priority_id == 2)
                        <span class="badge bg-warning">Medium</span>
                      @elseif($ticket->category->priority_id == 3)
                        <span class="badge bg-danger">High</span>
                      @endif
                    </td>
                    <td class="text-truncate" style="max-width: 200px;">{{ $ticket->detailTicket->source->name ?? '-' }}</td>
                    <td class="text-truncate" style="max-width: 200px;">{{ $ticket->Category->name ?? '-' }}</td>
                    <td class="text-truncate" style="max-width: 200px;">{{ $ticket->ticket_code ?? '-' }}</td>
                    <td class="text-truncate" style="max-width: 200px;">{{ $ticket->detailTicket->subject ?? '-' }}</td>
                    <td class="text-truncate" style="max-width: 200px;">
                      <span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->range_time)->diffForHumans() }}</span>
                    </td>
                    <td>
                      @if(auth()->user()->hasPermission('ticket-show'))
                          <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                      @endif
                    </td>
                  </tr>
                @endif
              @endforeach
              <tr>
                <td><span class="badge bg-success">Call</span></td>
                <td><span class="badge bg-primary">Open</span></td>
                <td><span class="badge bg-danger">High</span></td>
                <td>-</td>
                <td>Car</td>
                <td>C2310249</td>
                <td>Kendaraan mati mesin</td>
                <td><span class="badge bg-danger">1 Day Ago</span></td>
                <td><a href="{{ route('admin.call.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a></td>
              </tr>
            </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endforeach
@endsection