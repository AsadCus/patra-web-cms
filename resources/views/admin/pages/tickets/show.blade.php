@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Show</h4>
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Show</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td>Ticket Code</td>
            <td>{{ $ticket->ticket_code }}</td>
          </tr>
          <tr>
            <td>Category</td>
            <td>{{ $ticket->category->name }}</td>
          </tr>
          <tr>
            <td>Priority</td>
            <td>{{ $ticket->priority->name }}</td>
          </tr>
          <tr>
            <td>Range Time</td>
            <td>{{ $ticket->range_time }}</td>
          </tr>
          <tr>
            <td>Subject</td>
            <td>{{ $ticket->detailTicket->subject }}</td>
          </tr>
          <tr>
            <td>Content</td>
            <td>{{ $ticket->detailTicket->content }}</td>
          </tr>
          @if($ticket->detailTicket->location)
            <tr>
              <td>Location</td>
              <td>{{ $ticket->detailTicket->location }}</td>
            </tr>
          @endif
          @if($ticket->detailTicket->fileUpload)
            <tr>
              <td>Attachment</td>
              <td class="p-3">
                @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
                  <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100">
                @endforeach
              </td>
            </tr>
          @endif
          @if($ticket->detailTicket->number_plate)
            <tr>
              <td>Number Plate</td>
              <td>{{ $ticket->detailTicket->number_plate }}</td>
            </tr>
          @endif
          @if($ticket->detailTicket->driver_code)
            <tr>
              <td>Driver Code</td>
              <td>{{ $ticket->detailTicket->driver_code }}</td>
            </tr>
          @endif
          <tr>
            <td>Activity</td>
            <td class="p-3">
              <table class="table table-bordered">
                <tbody>
                  @foreach($ticket->ticketHistories as $ticketHistory)
                    <tr>
                      <td class="@if($ticketHistory->status == 1) bg-primary text-white @endif">
                        <div>{{ $ticketHistory->user->name }}</div>
                        <div>{{ $ticketHistory->activity->name }}</div>
                        <div>{{ $ticketHistory->time_in }}@if($ticketHistory->time_out) - {{ $ticketHistory->time_in }}@endif</div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </td>
          </tr>
          <tr>
            <td>Created At</td>
            <td>{{ $ticket->created_at }}</td>
          </tr>
        </tbody>
      </table>
      <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
    </div>
  </div>
</div>
@endsection