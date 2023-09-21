@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Forwarding</h4>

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
            <th>Actions</th>
            <th>Ticket Code</th>
            <th>Range time</th>
            <th>Subject</th>
            <th>Tanggal Dibuat</th>
          </tr>
        </thead>
        <tbody>
          @foreach($tickets as $ticket)
            <tr>
              <td>{{ $tickets->firstItem() + $loop->index }}</td>
              <td>
                <a href="{{ route('admin.ticket.show', $ticket->id) }}" class="btn btn-icon btn-primary"><i class="fa-solid fa-eye"></i></a>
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