@extends('admin.templates.pages')
@section('title')
@push('stylesheets')
  <style>
    @import url('https://fonts.googleapis.com/css?family=Roboto&display=swap');

    body{
      font-family: 'Roboto';
    }

    *, :after, :before {
    position: relative;
    box-sizing: border-box;
    }

    ul, li {
      margin:0;
      padding: 0;
    
    }

    .list-timeline-vertical {
      list-style: none;
      position: relative; 
      
    }
    .list-timeline-vertical::before {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 9px;
        border: 1px solid #696cff;
      }

    .list-timeline-vertical-item {
        position: relative;
        padding-left: 40px;
        margin-bottom: 10px;
    }
    .list-timeline-vertical:last-of-type {
          margin-bottom: 0;
        }

      
    .list-timeline-vertical-item::before {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        border: 3px solid darkgray;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        z-index: 3;

      }
    .list-timeline-vertical-item:first-of-type::before {
        top: 0;
      }
    .list-timeline-vertical-item::after {
        content: '';
        position: absolute;
        left: 0;
        top: 0;
        width: 20px;
        height: 20px;
        background-color: white; 
      }
    .list-timeline-vertical-item:first-of-type::after {
        top: 0;
      }
    .list-timeline-vertical-item:last-of-type::before {
        bottom: 0;
        top: auto;
      }
    .list-timeline-vertical-item:last-of-type::after {
        bottom: 0;
        top: auto;
      }

    p {
      width: 30%;
    }
    .tl-date,.w-32{font-size:.85em}body{background-color:#f9f9fa}@media (min-width:992px){.page-container{max-width:1140px;margin:0 auto}.page-sidenav{display:block!important}}.padding{padding:2rem}.w-32{width:32px!important;height:32px!important}.circle{border-radius:500px}.gd-warning{color:#fff;border:none;background:linear-gradient(45deg,#f4c414,#f45414) #f4c414}.timeline,.tl-dot{border-color:rgba(160,175,185,.15);position:relative}.timeline{padding:0;margin:0}.p-4{padding:1.5rem!important}.block,.card{background:#fff;border-width:0;border-radius:.25rem;box-shadow:0 1px 3px rgba(0,0,0,.05);margin-bottom:1.5rem}.mb-4,.my-4{margin-bottom:1.5rem!important}.tl-item{border-radius:3px;position:relative;display:-ms-flexbox;display:flex}.tl-item>*{padding:10px}.tl-item .avatar{z-index:2}.tl-item:last-child .tl-dot:after{display:none}.tl-item.active .tl-dot:before,tl-item.active .tl-dot:before{border-color:#448bff;box-shadow:0 0 0 4px rgba(68,139,255,.2)}.tl-dot:after,.tl-dot:before{content:'';position:absolute;border:2px solid;border-radius:50%;width:10px;height:10px;top:15px;left:50%;transform:translateX(-50%);border-color:inherit}.tl-dot:after{width:0;height:auto;top:25px;bottom:-15px;border-right-width:0;border-top-width:0;border-bottom-width:0;border-radius:0}.tl-content p:last-child{margin-bottom:0}.tl-date{margin-top:2px;min-width:100px;max-width:100px}.avatar{position:relative;line-height:1;border-radius:500px;white-space:nowrap;font-weight:700;display:-ms-flexbox;display:flex;-ms-flex-pack:center;justify-content:center;-ms-flex-align:center;align-items:center;-ms-flex-negative:0;flex-shrink:0;box-shadow:0 5px 10px 0 rgba(50,50,50,.15)}.b-warning{border-color:#f4c414!important}.b-primary{border-color:#448bff!important}.b-danger{border-color:#f54394!important}
  </style>
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light">Ticket /</span> Show 
    <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary float-end">Back</a>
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

  <div class="card mb-4">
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
                  <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}"><img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100"></a>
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
            <td style="width: 25%;">Created At</td>
            <td>{{ $ticket->created_at }}</td>
          </tr>
        </tbody>
      </table>
    </div>
  </div>

  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card">
        <h5 class="card-header">Action</h5>
        <div class="card-body">
          <div class="row">
            <div class="demo-inline-spacing">
              <div class="list-group list-group-horizontal-md text-md-center">
                <a class="list-group-item list-group-item-action active" id="process-list-item" data-bs-toggle="list" href="#horizontal-process">Process</a>
                <a class="list-group-item list-group-item-action" id="forwarding-list-item" data-bs-toggle="list" href="#horizontal-forwarding">Forwarding</a>
                <a class="list-group-item list-group-item-action" @if(auth()->user()->role_id == 1 || auth()->user()->role_id == 2 || auth()->user()->role_id == 3)@disabled(true)@endif id="assign-to-list-item" data-bs-toggle="list" href="#horizontal-assign-to">Assign To</a>
              </div>
              <div class="tab-content p-0 mt-0">
                <div class="tab-pane fade active show" id="horizontal-process">
                  <form action="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @if(!$cloasedTicket)
                      @if ($hasActivityId4)
                        <a href="{{ route('admin.ticket.post-closed', $ticket->id) }}" class="btn btn-danger">Closed</a>
                      @else
                        @if($comments)
                          <div class="mb-3" id="scrollable-container" style="min-height: max-content; max-height: 300px; overflow-y: auto; overflow-x: hidden;">
                            @foreach($comments as $comment)
                              @if($comment->added_by == auth()->id())
                                <div class="@if(!$loop->last) mb-3 @endif d-flex gap-2 justify-content-end">
                                  <div class="border rounded-start rounded-top p-2 ms-5">
                                    <div class="d-flex justify-content-between mb-2">
                                      <small>{{ \Carbon\Carbon::parse($comment->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') }}</small>
                                      <b>{{ $comment->addedBy->name }}</b>
                                    </div>
                                    <div>{{ $comment->notes }}</div>
                                  </div>
                                  <div class="avatar mt-auto">
                                    <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                                  </div>
                                </div>
                              @else
                                <div class="@if(!$loop->last) mb-3 @endif d-flex gap-2">
                                  <div class="avatar mt-auto">
                                    <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                                  </div>
                                  <div class="border rounded-end rounded-top p-2 me-5">
                                    <div class="d-flex justify-content-between mb-2">
                                      <b>{{ $comment->addedBy->name }}</b>
                                      <small>{{ \Carbon\Carbon::parse($comment->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') }}</small>
                                    </div>
                                    <div>{{ $comment->notes }}</div>
                                  </div>
                                </div>
                              @endif
                            @endforeach
                          </div>
                        @endif
                        <div class="mb-3">
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="d-flex justify-content-between">
                          <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                          @if ($hasActivityId3)
                            <a href="{{ route('admin.ticket.post-done', $ticket->id) }}" class="btn btn-danger"><i class="fa-solid fa-paper-plane"></i> Done</a>
                          @endif
                        </div>
                      @endif
                    @endif
                  </form>
                </div>
                <div class="tab-pane fade" id="horizontal-forwarding">
                  <form action="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                      <label class="form-label" for="">Process Owner <span class="text-danger">*</span></label>
                      <select class="form-select" name="division_id">
                        <option disabled selected>Open this select menu</option>
                        @foreach($divisions as $division)
                            <option value="{{ $division->id }}">{{ $division->name }}</option>
                        @endforeach
                      </select>
                      @error('division_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                      <label class="form-label" for="">Notes</label>
                      <textarea class="form-control" name="notes" rows="3"></textarea>
                      @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                    </div>
                    @if (!$hasActivityId4)
                      <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                        @if ($hasActivityId3)
                          <a href="{{ route('admin.ticket.post-done', $ticket->id) }}" class="btn btn-danger"><i class="fa-solid fa-paper-plane"></i> Done</a>
                        @endif
                      </div>
                    @endif
                  </form>
                </div>
                <div class="tab-pane fade" id="horizontal-assign-to">
                  <form action="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                      <label class="form-label" for="">Driver <span class="text-danger">*</span></label>
                      <select class="form-select" name="user_id">
                        <option disabled selected>Open this select menu</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->driver->driver_code }} - {{ $driver->name }}</option>
                        @endforeach
                      </select>
                      @error('user_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                      <label class="form-label" for="">Notes</label>
                      <textarea class="form-control" name="notes" rows="3"></textarea>
                      @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                    </div>
                    @if (!$hasActivityId4)
                      <div class="d-flex justify-content-between">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                        @if ($hasActivityId3)
                          <a href="{{ route('admin.ticket.post-done', $ticket->id) }}" class="btn btn-danger"><i class="fa-solid fa-paper-plane"></i> Done</a>
                        @endif
                      </div>
                    @endif
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <h5 class="card-header">Timeline</h5>
        <div class="card-body">
          <div class="timeline">
            @foreach($ticket->ticketHistories as $ticketHistory)
              <div class="tl-item @if($ticketHistory->status == 1) active @endif">
                  <div class="tl-dot b-danger"></div>
                  <div class="tl-content w-100">
                      <div class="d-flex justify-content-between">
                        <div class="fw-bold @if($ticketHistory->status == 1) text-primary @endif">{{ $ticketHistory->activity->public_name }}</div>
                        @if($ticketHistory->read_by)<div class="small">Read by <badge class="badge badge-xs badge-dark bg-dark"><i class="fa fa-user"></i> {{ $ticketHistory->readBy->name }}</badge></div>@endif
                      </div>
                      <div class="text-muted small"><span class="text-muted">{{ $ticketHistory->addedBy->role->name }}</span> @if($ticketHistory->division_id)- <span class="text-muted">{{ $ticketHistory->division->name }}</span>@endif @if($ticketHistory->user_id)- <span class="text-muted">{{ $ticketHistory->user->name }}</span>@endif</div>
                      <div class="text-muted mt-1 small">{{ \Carbon\Carbon::parse($ticketHistory->time_in)->isoFormat('DD-MM-YYYY HH:mm:ss') }} @if($ticketHistory->time_out)- {{ \Carbon\Carbon::parse($ticketHistory->time_out)->isoFormat('DD-MM-YYYY HH:mm:ss') }}@endif</div>
                  </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- <div class="row">
    <div class="col-md-6">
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
              @if($comments)
                <div class="mb-3" id="scrollable-container" style="min-height: max-content; max-height: 300px; overflow-y: auto; overflow-x: hidden;">
                  @foreach($comments as $comment)
                    @if($comment->added_by == auth()->id())
                      <div class="@if(!$loop->last) mb-3 @endif d-flex gap-2">
                        <div class="border rounded-start rounded-top p-2 ms-5">
                          <div class="d-flex justify-content-between mb-2">
                            <small>{{ \Carbon\Carbon::parse($comment->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') }}</small>
                            <b>{{ $comment->addedBy->name }}</b>
                          </div>
                          <div>{{ $comment->notes }}</div>
                        </div>
                        <div class="avatar mt-auto">
                          <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                      </div>
                    @else
                      <div class="@if(!$loop->last) mb-3 @endif d-flex gap-2">
                        <div class="avatar mt-auto">
                          <img src="{{ asset('admin/assets/img/avatars/1.png') }}" alt class="w-px-40 h-auto rounded-circle" />
                        </div>
                        <div class="border rounded-end rounded-top p-2 me-5">
                          <div class="d-flex justify-content-between mb-2">
                            <b>{{ $comment->addedBy->name }}</b>
                            <small>{{ \Carbon\Carbon::parse($comment->created_at)->isoFormat('DD-MM-YYYY HH:mm:ss') }}</small>
                          </div>
                          <div>{{ $comment->notes }}</div>
                        </div>
                      </div>
                    @endif
                  @endforeach
                </div>
              @endif
              @if(!$cloasedTicket)
                @if ($hasActivityId4)
                  <a href="{{ route('admin.ticket.post-closed', $ticket->id) }}" class="btn btn-danger">Closed</a>
                @else
                  <div class="mb-3">
                    <textarea class="form-control" name="notes" rows="3"></textarea>
                    @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                  </div>
                  <button type="submit" class="btn btn-primary">Submit</button>
                  @if ($hasActivityId3)
                    <a href="{{ route('admin.ticket.post-done', $ticket->id) }}" class="btn btn-danger">Done</a>
                  @endif
                @endif
              @endif
            </div>
            <div class="forwarding">
              <div class="mb-3">
                <label class="form-label" for="">Process Owner <span class="text-danger">*</span></label>
                <select class="form-select" name="division_or_user">
                  <option disabled selected>Open this select menu</option>
                  @foreach($divisions as $division)
                      <option value="division_{{ $division->id }}">{{ $division->name }}</option>
                  @endforeach
                </select>
                @error('user_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              <div class="mb-3">
                <label class="form-label" for="">Notes</label>
                <textarea class="form-control" name="notes" rows="3"></textarea>
                @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
              </div>
              @if (!$hasActivityId4)
                <button type="submit" class="btn btn-primary">Submit</button>
                @if ($hasActivityId3)
                  <a href="{{ route('admin.ticket.post-done', $ticket->id) }}" class="btn btn-danger">Done</a>
                @endif
              @endif
            </div>
          </div>
        </div>
      </form>
    </div>
    <div class="col-md-6">
      <div class="card">
        <div class="card-body">
          <div class="mb-3" id="scrollable-container2" style="min-height: max-content; max-height: 300px; overflow-y: auto; overflow-x: hidden;">
            <ul class="list-timeline-vertical">
              @foreach($filteredHistories as $ticketHistory)
                <li class="list-timeline-vertical-item">
                  <div>
                    <b>{{ $ticketHistory->activity->public_name }}</b> <span class="text-danger small">{{ $ticketHistory->addedBy->name }} <i class="fa-solid fa-star text-danger"></i></span><br>
                    <div><small>{{ \Carbon\Carbon::parse($ticketHistory->time_in)->isoFormat('DD-MM-YYYY HH:mm:ss') }}@if($ticketHistory->time_out) - {{ \Carbon\Carbon::parse($ticketHistory->time_out)->isoFormat('DD-MM-YYYY HH:mm:ss') }}@endif</small></div>
                    @if($ticketHistory->activity_id == 2)
                      <div class="text-primary"><small>Read at : {{ \Carbon\Carbon::parse($ticketHistory->read_at)->isoFormat('DD-MM-YYYY HH:mm:ss') }}</small></div>
                    @endif
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div> --}}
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
    var latitude = {{ $ticket->detailTicket->lat }};
    var longitude = {{ $ticket->detailTicket->long }};
    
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
<script type="text/javascript">
  $(document).ready(function () {
    function scrollToBottom() {
        var container = document.getElementById('scrollable-container');
        var container2 = document.getElementById('scrollable-container2');
        container.scrollTop = container.scrollHeight;
        container2.scrollTop = container2.scrollHeight;
    }

    window.addEventListener('load', scrollToBottom);
  });
</script>

<script type="text/javascript">
  $(document).ready(function() {
    $("#horizontal-process form, #horizontal-forwarding form, #horizontal-assign-to form").submit(function(event) {
      var activeTabId = $(".list-group-item.active").attr("id");
      $(this).append('<input type="hidden" name="active_tab" value="' + activeTabId + '">');
    });
  });

  document.addEventListener("DOMContentLoaded", function () {
    var processTab = document.getElementById("process-list-item");
    var forwardingTab = document.getElementById("forwarding-list-item");
    var assignToTab = document.getElementById("assign-to-list-item");

    var processForm = document.querySelector("#horizontal-process form");
    var forwardingForm = document.querySelector("#horizontal-forwarding form");
    var assignToForm = document.querySelector("#horizontal-assign-to form");

    processTab.addEventListener("click", function () {
      processForm.querySelectorAll("[required]").forEach(function (element) {
        element.removeAttribute("required");
      });
    });

    forwardingTab.addEventListener("click", function () {
      processForm.querySelectorAll("[required]").forEach(function (element) {
        element.removeAttribute("required");
      });

      forwardingForm.querySelectorAll("[required]").forEach(function (element) {
        element.setAttribute("required", "required");
      });
    });

    assignToTab.addEventListener("click", function () {
      processForm.querySelectorAll("[required]").forEach(function (element) {
        element.removeAttribute("required");
      });

      assignToForm.querySelectorAll("[required]").forEach(function (element) {
        element.setAttribute("required", "required");
      });
    });
  });
</script>
@endpush
