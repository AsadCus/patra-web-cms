@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Forwarding 
    @if(auth()->user()->hasPermission('ticket-create'))
    <a href="{{ route('admin.ticket.create') }}" class="btn btn-primary float-end"><i class="fa-solid fa-plus"></i> Add</a>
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
      <table class="table table-borderless row-border hover compact" id="table" style="width: 100%;">
        <thead>
          <tr>
            <th>No.</th>
            <th>Status</th>
            <th>Priority</th>
            <th>Ticket Code</th>
            <th>Target time</th>
            <th>Subject</th>
            <th>Created At</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tickets as $ticket)
            <tr>
              <td class="text-truncate" style="max-width: 300px;">{{ $tickets->firstItem() + $loop->index }}</td>
              <td class="text-truncate" style="max-width: 300px;">
                <span class="badge bg-info">
                  Forwarding <br>
                  <small>
                      @if ($ticket->ticketHistories->last()->user_id !== null)
                          to {{ $ticket->ticketHistories->last()->user->name }}
                      @elseif ($ticket->ticketHistories->last()->division_id !== null)
                          to {{ $ticket->ticketHistories->last()->division->name }}
                      @endif
                  </small>
                </span>
              </td>
              <td>
                @if($ticket->priority->id == 1)
                  <span class="badge bg-success">Low</span>
                @elseif($ticket->priority->id == 2)
                  <span class="badge bg-warning">Medium</span>
                @elseif($ticket->priority->id == 3)
                  <span class="badge bg-danger">High</span>
                @endif
              </td>
              <td class="text-truncate" style="max-width: 300px;">{{ $ticket->ticket_code }}</td>
              <td class="text-truncate" style="max-width: 300px;"><span class="badge bg-danger">{{ $ticket->range_time }}</span></td>
              <td class="text-truncate" style="max-width: 300px;">{{ $ticket->detailTicket->subject }}</td>
              <td class="text-truncate" style="max-width: 300px;">{{ \Carbon\Carbon::parse($ticket->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') }}</td>
              <td>
                <form action="{{ route('admin.ticket.destroy', $ticket->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  @if(auth()->user()->hasPermission('ticket-show'))
                  <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  @endif
                  @if ($ticket->activity_id == 1)
                    @if(auth()->user()->hasPermission('ticket-edit'))
                    <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-sm btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                    @endif
                  @endif
                  @if ($ticket->activity_id == 1)
                    @if(auth()->user()->hasPermission('ticket-delete'))
                    <button type="button" class="btn btn-sm btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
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