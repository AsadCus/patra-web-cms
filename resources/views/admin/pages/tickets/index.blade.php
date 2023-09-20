@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4">Ticket</h4>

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
    <div class="card-header d-flex justify-content-between p-3">
      <div class="col-md-10">
        <a href="{{ route('admin.ticket.create') }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-plus"></i></a>
      </div>
      <div class="col-md-2">
        <input type="text" class="form-control" name="name">
      </div>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>No.</th>
            <th>Actions</th>
            <th>Ticket Code</th>
            <th>Range time</th>
            <th>Subject</th>
            <th>Activity</th>
            <th>Created At</th>
          </tr>
        </thead>
        <tbody>
          @forelse($tickets as $ticket)
            <tr>
              <td>{{ $tickets->firstItem() + $loop->index }}</td>
              <td>
                <form action="{{ route('admin.ticket.destroy', $ticket->id) }}" method="POST">
                  @csrf
                  @method('DELETE')
                  <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
                  <a href="{{ route('admin.ticket.edit', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-pen"></i></a>
                  <button type="button" class="btn btn-icon btn-danger delete"><i class="fa-solid fa-trash"></i></button>
                </form>
              </td>
              <td>{{ $ticket->ticket_code }}</td>
              <td>{{ $ticket->range_time }}</td>
              <td>{{ $ticket->detailTicket->subject }}</td>
              <td>
                @if($ticket->ticketHistories->where('activity_id', 1)->where('status', 1)->last())
                  <span class="badge bg-success">Open</span>
                @elseif($ticket->ticketHistories->where('activity_id', 2)->where('status', 1)->last())
                  <span class="badge bg-info">Forwarding</span>
                @elseif($ticket->ticketHistories->where('activity_id', 3)->where('status', 1)->last())
                  <span class="badge bg-warning">Process</span>
                @endif
              </td>
              <td>{{ $ticket->created_at }}</td>
            </tr>
          @empty
            <tr>
              <td class="text-center" colspan="6">No records found</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer p-3">
      @if($tickets->hasPages())
        {{ $tickets->links('pagination::bootstrap-4') }}
      @else
        <div class="text-end">No more records</div>
      @endif
    </div>
  </div>
</div>
@endsection