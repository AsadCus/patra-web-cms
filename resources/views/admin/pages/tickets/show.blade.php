@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Show</h4>
  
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

  <div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Pemohon</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td style="width: 25%;">Name</td>
            <td>{{ $ticket->pemohon->name }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Email</td>
            <td>{{ $ticket->pemohon->email }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Phone Number</td>
            <td>{{ $ticket->pemohon->phone_number }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Gender</td>
            <td>
              @if($ticket->pemohon->gender == 'men')
                Men
              @else
                Women
              @endif
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="card mb-3">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Ticket</h5>
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-3">
        <tbody>
          <tr>
            <td style="width: 25%;">Ticket Code</td>
            <td>{{ $ticket->ticket_code }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Category</td>
            <td>{{ $ticket->category->name }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Priority</td>
            <td>{{ $ticket->priority->name }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Target Time</td>
            <td>{{ $ticket->range_time }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Subject</td>
            <td>{{ $ticket->detailTicket->subject }}</td>
          </tr>
          <tr>
            <td style="width: 25%;">Content</td>
            <td>{{ $ticket->detailTicket->content }}</td>
          </tr>
          @if($ticket->detailTicket->location)
            <tr>
              <td>Location</td>
              <td>
                <div id="map2" style="height: 400px; width: 100%;"></div>
              </td>
            </tr>
          @endif
          @if($ticket->detailTicket->fileUpload)
            <tr>
              <td style="width: 25%;">Attachment</td>
              <td class="p-3">
                @foreach($ticket->detailTicket->fileUpload->attachments as $attachment)
                  <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100">
                @endforeach
              </td>
            </tr>
          @endif
          @if($ticket->detailTicket->number_plate)
            <tr>
              <td style="width: 25%;">Number Plate</td>
              <td>{{ $ticket->detailTicket->number_plate }}</td>
            </tr>
          @endif
          @if($ticket->detailTicket->driver_code)
            <tr>
              <td style="width: 25%;">Driver Code</td>
              <td>{{ $ticket->detailTicket->driver_code }}</td>
            </tr>
          @endif
          <tr>
            <td style="width: 25%;">Activity</td>
            <td class="p-3">
              <table class="table table-bordered">
                <tbody>
                  @foreach($ticket->ticketHistories as $ticketHistory)
                    <tr>
                      <td class="{{ $ticketHistory->status == 1 ? 'bg-primary text-white' : '' }}">
                        @if($ticketHistory->user)
                          <div>{{ $ticketHistory->user->name }}</div>
                        @endif
                        <div>{{ $ticketHistory->activity->name }}</div>
                        <div>{{ $ticketHistory->time_in }}@if($ticketHistory->time_out) - {{ $ticketHistory->time_out }}@endif</div>
                      </td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </td>
          </tr>
          <tr>
            <td style="width: 25%;">Created At</td>
            <td>{{ $ticket->created_at }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="row">
    <div class="col-md-6">
      @if (
        $latestTicketHistory->activity_id == 1 ||
        $latestTicketHistory->user_id == auth()->id() ||
        $latestTicketHistory->division_id == auth()->user()->division_id ||
        in_array(auth()->user()->role_id, [1, 2, 3])
      )
        <form action="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="mb-0">Forwarding</h5>
              <div class="form-check form-switch mb-2">
                <input class="form-check-input action" type="checkbox" name="flexSwitchCheckChecked" id="flexSwitchCheckChecked">
              </div>
            </div>
            <div class="card-body">
              <div class="tidak-forwarding">
                <div class="mb-3">
                  <label class="form-label" for="">Notes</label>
                  <textarea class="form-control" name="notes" rows="3"></textarea>
                  @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
              <div class="forwarding">
                <div class="mb-3">
                  <label class="form-label" for="">Process Owner <span class="text-danger">*</span></label>
                  <select class="form-select" name="division_or_user">
                    <option disabled selected>Open this select menu</option>
                    @foreach($divisions as $division)
                        <option value="division_{{ $division->id }}">{{ $division->name }}</option>
                    @endforeach
                    @foreach($processOwners as $user)
                        <option value="user_{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                  </select>
                  @error('user_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                  <label class="form-label" for="">Notes</label>
                  <textarea class="form-control" name="notes" rows="3"></textarea>
                  @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                </div>
              </div>
              <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary">Cancel</a>
              <button type="submit" class="btn btn-primary">Submit</button>
            </div>
          </div>
        </form>
      @endif
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <ul class="list-timeline-vertical">
            <li class="list-timeline-vertical__item">
                <p class="">
                <strong>lorem ipsum </strong><br>
                18 februari 2020 17:08 uur
            </p>
            </li>
            <li class="list-timeline-vertical__item">
                <p class="">
                    <strong>lorem ipsum</strong><br>
                    19 februari 2020 10:08
                    uur. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt
                </p>
            </li>
<li class="list-timeline-vertical__item">
                <p class="">
                    <strong>Lorem ipsum dolar</strong><br>
                    3 maart 2020 18:08
                    uur. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
            </li>
</li>
<li class="list-timeline-vertical__item">
                <p class="">
                    <strong>Lorem ipsum dolar</strong><br>
                    4 maart 2020 18:08
                    uur. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
            </li>
</li>
<li class="list-timeline-vertical__item">
                <p class="">
                    <strong>Lorem ipsum dolar</strong><br>
                    5 maart 2020 18:08
                    uur. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.
                </p>
            </li>
        </ul>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
<script>
  $(document).ready(function () {
  var forwardingTextarea = $('.forwarding textarea');
  var forwardingSelect = $('.forwarding select');
  var tidakForwardingTextarea = $('.tidak-forwarding textarea');

  $('.tidak-forwarding').show();
  $('.forwarding').hide();
  tidakForwardingTextarea.val('');

  $('.action').change(function () {
    if ($('.action').is(':checked')) {
      $('.forwarding').show();
      $('.tidak-forwarding').hide();
      tidakForwardingTextarea.val('');
      forwardingSelect.val('');
      forwardingTextarea.val('');
    } else {
      $('.tidak-forwarding').show();
      $('.forwarding').hide();
      forwardingTextarea.val('');
      forwardingSelect.val('');
    }
  });
});
</script>
<script type="text/javascript">
  var map;
  
  function initMap() {
    var locationString = "{{ $ticket->detailTicket->location }}";
    var locationArray = locationString.split(',');

    var latitude = parseFloat(locationArray[0]);
    var longitude = parseFloat(locationArray[1]);
    
    var myLatLng = {lat: latitude, lng: longitude};
    
    map = new google.maps.Map(document.getElementById('map2'), {
      center: myLatLng,
      zoom: 14
    });
        
    var marker = new google.maps.Marker({
      position: myLatLng,
      map: map,
      title: latitude + ', ' + longitude 
    });			
  }
  </script>
@endpush