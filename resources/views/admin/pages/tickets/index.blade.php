@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Ticket <a href="{{ route('admin.ticket.create') }}" class="btn btn-primary float-end">Add <i class="fa-solid fa-plus"></i></a></h4>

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
    <div class="table-responsive text-nowrap p-4">
      <table class="table table-borderless row-border hover" id="table">
        <thead>
          <tr>
            <th>No.</th>
            <th>Activity</th>
            <th>Actions</th>
            <th>Ticket Code</th>
            <th>Target time</th>
            <th>Subject</th>
            <th>Tanggal Dibuat</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tickets as $ticket)
            <tr>
              <td>{{ $tickets->firstItem() + $loop->index }}</td>
              <td>
                @if($ticket->ticketHistories->where('activity_id', 1)->where('status', 1)->last())
                  <span class="badge bg-primary">Open</span>
                @elseif($ticket->ticketHistories->where('activity_id', 2)->where('status', 1)->last())
                  <span class="badge bg-info">Forwarding</span>
                @elseif($ticket->ticketHistories->where('activity_id', 3)->where('status', 1)->last())
                  <span class="badge bg-warning">Process</span>
                @elseif($ticket->ticketHistories->where('activity_id', 4)->where('status', 1)->last())
                  <span class="badge bg-success">Done</span>
                @elseif($ticket->ticketHistories->where('activity_id', 5)->where('status', 1)->last())
                  <span class="badge bg-secondary">Closed</span>
                @elseif($ticket->ticketHistories->where('activity_id', 6)->where('status', 1)->last())
                  <span class="badge bg-danger">Re-Open</span>
                @endif
              </td>
              <td>
                @if($ticket->ticketHistories->where('activity_id', 1)->where('status', 1)->last())
                  <form action="{{ route('admin.ticket.destroy', $ticket->id) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                    <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                    <button type="button" class="btn btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                  </form>
                @else
                  <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                @endif
              </td>
              <td>{{ $ticket->ticket_code }}</td>
              <td>{{ $ticket->range_time }}</td>
              <td>{{ $ticket->detailTicket->subject }}</td>
              <td>{{ $ticket->created_at->setTimezone('Asia/Jakarta') }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>
@endsection