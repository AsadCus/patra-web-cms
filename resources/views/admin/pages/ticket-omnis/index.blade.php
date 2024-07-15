@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Ticket Omni
    @if(auth()->user()->hasPermission('ticket-create'))
    <a href="{{ route('admin.ticket.create', ['ticket_type' => 'omni']) }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Ticket</a>
    {{-- <a href="{{ route('admin.ticket.create', ['ticket_type' => 'call', 'phone_number' => '081290573256']) }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add Ticket</a> --}}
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
      <table class="table row-border hover compact datatableTicket" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Status</th>
            <th>Priority</th>
            <th>Type</th>
            <th>Category</th>
            <th>Ticket Code</th>
            <th>Subject</th>
            <th>Target time</th>
            <th>Created By</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tickets as $ticket)
            @php
              $latestHistory = $ticket->ticketHistories->where('status', 1)->last();
              $activityId = $latestHistory ? $latestHistory->activity_id : null;
            @endphp
            <tr class="
              @if($ticket->status == 1)
                @if (in_array(auth()->user()->role_id, [1, 2, 3, 4]))
                  @if ($ticket->ticketHistories->last() && $ticket->ticketHistories->last()->status == 1 && is_null($ticket->ticketHistories->last()->read_by)) table-active @endif
                @elseif (auth()->user()->division_id == $ticket->ticketHistories->last()->division_id &&
                  is_null($ticket->ticketHistories->last()->read_by) && $ticket->ticketHistories->last()->status == 1 && $ticket->ticketHistories->last()->activity_id == 2) table-active
                @endif
              @else
              @endif
            ">
              <td class="text-truncate" style="max-width: 200px;">{{ $loop->iteration }}</td>
              <td>
                @if($ticket->status == 1)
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
                    <span class="badge bg-dark">Closed</span>
                  @elseif($activityId === 6)
                    <span class="badge bg-danger">Re-Open</span>
                  @endif
                @elseif($ticket->status == 2)
                    <span class="badge bg-secondary">Inactive</span>
                @else
                    <span class="badge bg-secondary">Draft</span>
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
              <td>
                @if($ticket->type == 1)
                  <span class="badge bg-primary">Ticket</span>
                @elseif($ticket->type == 2)
                  <span class="badge bg-warning">Call</span>
                @elseif($ticket->type == 3)
                  <span class="badge bg-danger">Omni</span>
                @endif
              </td>
              <td class="text-truncate" style="max-width: 200px;">{{ $ticket->Category->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 200px;">{{ $ticket->ticket_code ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 200px;">{{ $ticket->detailTicket->subject ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 200px;">
                <span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->isPast() ? 'Time out' : \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->diffForHumans() }}</span>
              </td>
              <td class="text-truncate" style="max-width: 200px;">{{ $ticket->user->name ?? '-' }}</td>
              <td class="text-truncate" style="max-width: 200px;">
                <form action="{{ route('admin.ticket.destroy', $ticket->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('ticket-show'))
                    @if($ticket->status == 1)
                      <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                    @endif
                  @endif
                  @if($ticket->status == 1 || $ticket->status == 3)
                    @if ($activityId === 1)
                      @if(auth()->user()->hasPermission('ticket-edit'))
                      <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-sm btn-icon btn-warning"><i class="fa-solid fa-pen"></i></a>
                      @endif
                    @endif
                  @endif
                  @if($ticket->status == 1)
                    @if (auth()->user()->role_id === 1)
                      @if(auth()->user()->hasPermission('ticket-delete'))
                        <button type="button" class="btn btn-sm btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                      @endif
                    @endif
                  @endif
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection
