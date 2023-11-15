@extends('admin.templates.pages')
@section('title')
@push('plugins')
  @include('admin.templates.plugins.map')
  @include('admin.templates.plugins.timeline')
  @include('admin.templates.plugins.lightbox')
  @include('admin.templates.plugins.sweetalert')
  @include('admin.templates.plugins.loading-overlay')
  @include('admin.templates.plugins.select2')
@endpush
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <h4 class="fw-bold py-3 mb-4"><span class="text-muted fw-light"><a href="{{ route('admin.ticket.index') }}" class="text-muted">Ticket</a></span> / Show
    <a href="{{ route('admin.ticket.index') }}" class="btn btn-secondary float-end"><i class="fa fa-arrow-left"></i>&nbsp; Back</a>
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

  <div class="row">
    <div class="col-md-8">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Caller</h5>
        </div>
        <div class="card-body">
          <table style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Driver Code:</td>
                <td>{{ $ticket->pemohon->driver_id ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Name:</td>
                <td>{{ $ticket->pemohon->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Email:</td>
                <td>{{ $ticket->pemohon->email ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Phone Number:</td>
                <td>{{ $ticket->pemohon->phone_number ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Gender:</td>
                <td>
                  @if($ticket->pemohon->gender == 'men')
                    Men
                  @elseif($ticket->pemohon->gender == 'women')
                    Women
                  @else
                    -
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
          <table style="width: 100%;">
            <tbody>
              <tr>
                <td class="align-top" style="width: 25%;">Ticket Code:</td>
                <td><span class="badge bg-primary">{{ $ticket->ticket_code }}</span></td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Type Ticket:</td>
                <td>
                  @if($ticket->type == 1)
                    <span class="badge bg-success">Ticket</span>
                  @elseif($ticket->type == 2)
                    <span class="badge bg-warning">Call</span>
                  @elseif($ticket->type == 3)
                    <span class="badge bg-danger">Omni</span>
                  @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Source (Channel):</td>
                <td>{{ $ticket->detailTicket->source->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Category:</td>
                <td>{{ $ticket->category->name ?? '-' }}</td>
              </tr>
              @if($ticket->detailTicket->number_plate)
                <tr>
                  <td class="align-top" style="width: 25%;">Number Plate:</td>
                  <td>{{ $ticket->detailTicket->number_plate }}</td>
                </tr>
              @endif
              @if($ticket->detailTicket->driver_code)
                <tr>
                  <td class="align-top" style="width: 25%;">Driver Code:</td>
                  <td>{{ $ticket->detailTicket->driver_code }}</td>
                </tr>
              @endif
              <tr>
                <td class="align-top" style="width: 25%;">Target Time:</td>
                <td>{{ \Carbon\Carbon::parse($ticket->range_time)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Subject:</td>
                <td>{{ $ticket->detailTicket->subject ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Content:</td>
                <td>{{ $ticket->detailTicket->content ?? '-' }}</td>
              </tr>
              @if($ticket->detailTicket->location)
                <tr>
                  <td class="align-top" style="width: 25%;">Location:</td>
                  <td>
                    <div id="map2" style="height: 400px; width: 100%;"></div>
                  </td>
                </tr>
                <tr>
                  <td class="align-top" style="width: 25%;">Location Details:</td>
                  <td>{{ $ticket->detailTicket->location_details ?? '-' }}</td>
                </tr>
              @endif
              @if($ticket->detailTicket->fileUpload)
                <tr>
                  <td class="align-top" style="width: 25%;">Attachment:</td>
                  <td>
                    @forelse($ticket->detailTicket->fileUpload->attachments as $attachment)
                      <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}"><img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100"></a>
                    @empty
                      -
                    @endforelse
                  </td>
                </tr>
              @endif
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($ticket->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($ticket->updated_at)->format('d M Y H:m:s') ?? '-' }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>

      @if(!$checkIfHasClosed)
        @if(auth()->user()->role_id == 3 || !$checkIfHasDone)
          {{-- /* --------------------------------- action --------------------------------- */ --}}
          <div class="card">
            <h5 class="card-header">Action</h5>
            <div class="card-body">
              <div class="row">
                <div class="demo-inline-spacing">
                  <div class="list-group list-group-horizontal-md text-md-center">

                    {{-- /* --------------------------------- process -------------------------------- */ --}}
                    <a class="list-group-item list-group-item-action
                      @if($checkIfHasDone || $checkIfHasClosed) list-group-item-secondary @else active @endif
                    "
                      @if($checkIfHasDone || $checkIfHasClosed) @disabled(true) @endif
                    id="process-list-item" data-bs-toggle="list" href="#horizontal-process">Process</a>

                    {{-- /* ------------------------------- forwarding ------------------------------- */ --}}
                    <a class="list-group-item list-group-item-action
                      @if($checkIfHasDone || $checkIfHasClosed) list-group-item-secondary @endif
                    "
                      @if($checkIfHasDone || $checkIfHasClosed) @disabled(true) @endif
                    id="process-list-item" data-bs-toggle="list" href="#horizontal-forwarding">Forwarding</a>

                    {{-- /* -------------------------------- assign to ------------------------------- */ --}}
                    <a class="list-group-item list-group-item-action
                      @if($checkIfHasDone || $checkIfHasClosed || auth()->user()->role_id != 4) list-group-item-secondary @endif
                    "
                      @if($checkIfHasDone || $checkIfHasClosed || auth()->user()->role_id != 4) @disabled(true) @endif
                    id="process-list-item" data-bs-toggle="list" href="#horizontal-assign-to">Assign To</a>

                    {{-- /* ---------------------------------- done ---------------------------------- */ --}}
                    <a class="list-group-item list-group-item-action
                      @if(!($checkIfHasProcess && auth()->user()->role_id == 3)) list-group-item-secondary @endif
                    "
                      @if(!($checkIfHasProcess && auth()->user()->role_id == 3)) @disabled(true) @endif
                    id="process-list-item" data-bs-toggle="list" href="#horizontal-done">Done</a>

                    {{-- /* --------------------------------- reopen --------------------------------- */ --}}
                    <a class="list-group-item list-group-item-action
                      @if(!($checkIfHasDone && auth()->user()->role_id == 3)) list-group-item-secondary @endif
                    "
                      @if(!($checkIfHasDone && auth()->user()->role_id == 3)) @disabled(true) @endif
                    id="process-list-item" data-bs-toggle="list" href="#horizontal-reopen">Reopen</a>

                    {{-- /* --------------------------------- closed --------------------------------- */ --}}
                    <a class="list-group-item list-group-item-action
                      @if(!($checkIfHasDone && auth()->user()->role_id == 3)) list-group-item-secondary @endif
                    "
                      @if(!($checkIfHasDone && auth()->user()->role_id == 3)) @disabled(true) @endif
                    id="process-list-item" data-bs-toggle="list" href="#horizontal-closed">Closed</a>

                  </div>
                  <div class="tab-content p-0 mt-0">
                    
                    {{-- /* --------------------------------- process -------------------------------- */ --}}
                    <div class="tab-pane fade active show" id="horizontal-process">
                      <form id="process" action="{{ route('admin.ticket.post-process', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">The person who will receive the email (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                            @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                            @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Message <span class="text-danger">*</span></label>
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                    </div>

                    {{-- /* --------------------------------- forwarding -------------------------------- */ --}}
                    <div class="tab-pane fade" id="horizontal-forwarding">
                      <form id="forwarding" action="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">The person who will receive the email (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                            @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                            @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Process Owner <span class="text-danger">*</span></label>
                          <select class="form-select" name="division_id">
                            <option value="" selected>Open this select menu</option>
                            @foreach($divisions as $division)
                                <option value="{{ $division->id }}">{{ $division->name }}</option>
                            @endforeach
                          </select>
                          @error('division_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Message <span class="text-danger">*</span></label>
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                    </div>

                    {{-- /* --------------------------------- assign to -------------------------------- */ --}}
                    <div class="tab-pane fade" id="horizontal-assign-to">
                      <form id="assign-to" action="{{ route('admin.ticket.post-assign-to', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">The person who will receive the email (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                            @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                            @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Driver <span class="text-danger">*</span></label>
                          <select class="form-select" name="user_id">
                            <option value="" disabled selected>Open this select menu</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}">{{ $driver->driver->driver_code }} - {{ $driver->name }}</option>
                            @endforeach
                          </select>
                          @error('user_id')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Message <span class="text-danger">*</span></label>
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                    </div>

                    {{-- /* --------------------------------- done -------------------------------- */ --}}
                    <div class="tab-pane fade" id="horizontal-done">
                      <form id="done" action="{{ route('admin.ticket.post-done', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">The person who will receive the email (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                            @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                            @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Message <span class="text-danger">*</span></label>
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                    </div>

                    {{-- /* --------------------------------- reopen -------------------------------- */ --}}
                    <div class="tab-pane fade" id="horizontal-reopen">
                      <form id="reopen" action="{{ route('admin.ticket.post-reopen', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">The person who will receive the email (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                            @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                            @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Message <span class="text-danger">*</span></label>
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                    </div>

                    {{-- /* --------------------------------- closed -------------------------------- */ --}}
                    <div class="tab-pane fade" id="horizontal-closed">
                      <form id="closed" action="{{ route('admin.ticket.post-closed', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">The person who will receive the email (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                            @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                            @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <div class="mb-3">
                          <label class="form-label" for="">Message <span class="text-danger">*</span></label>
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                    </div>

                    {{-- /* --------------------------------- process -------------------------------- */
                    <div class="tab-pane fade active show" id="horizontal-process">
                      <form id="forwarding" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <textarea class="form-control" name="notes" rows="3"></textarea>
                          @error('notes')<div class="form-text text-danger">{{ $message }}</div>@enderror
                        </div>
                        @if(!$checkIfHasClosed)
                          @if (!$checkIfHasDone)
                            <div class="d-flex justify-content-between">
                              <button type="button" class="btn btn-primary" data-action="forwarding" data-route="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" data-name="Process"><i class="fa-solid fa-check"></i> Submit</button>
                              @if($checkIfHasProcess)
                                <button type="button" class="btn btn-danger" data-action="done" data-route="{{ route('admin.ticket.post-done', $ticket->id) }}" data-name="Done"><i class="fa-solid fa-paper-plane"></i> Done</button>
                              @endif
                            </div>
                          @else
                            <button type="button" class="btn btn-danger float-start" data-action="reopen" data-route="{{ route('admin.ticket.post-reopen', $ticket->id) }}" data-name="Reopen">Reopen</button>
                            <button type="button" class="btn btn-danger float-end" data-action="closed" data-route="{{ route('admin.ticket.post-closed', $ticket->id) }}" data-name="Closed">Closed</button>
                          @endif
                        @else
                        @endif
                      </form>
                    </div>
                    
                    /* ------------------------------- forwarding ------------------------------- */
                    <div class="tab-pane fade" id="horizontal-forwarding">
                      <form  method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                          <label class="form-label" for="">Process Owner <span class="text-danger">*</span></label>
                          <select class="form-select" name="division_id">
                            <option value="" selected>Open this select menu</option>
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
                        @if(!$checkIfHasClosed)
                          @if (!$checkIfHasDone)
                            <div class="d-flex justify-content-between">
                              <button type="button" class="btn btn-primary" data-action="forwarding" data-route="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" data-name="Forwarding"><i class="fa-solid fa-check"></i> Submit</button>
                              @if ($checkIfHasProcess)
                                <button type="button" class="btn btn-danger" data-action="done" data-route="{{ route('admin.ticket.post-done', $ticket->id) }}" data-name="Done"><i class="fa-solid fa-paper-plane"></i> Done</button>
                              @endif
                            </div>
                          @else
                            <button type="button" class="btn btn-danger float-start" data-action="reopen" data-route="{{ route('admin.ticket.post-reopen', $ticket->id) }}" data-name="Reopen">Reopen</button>
                            <button type="button" class="btn btn-danger float-end" data-action="closed" data-route="{{ route('admin.ticket.post-closed', $ticket->id) }}" data-name="Closed">Closed</button>
                          @endif
                        @else
                        @endif
                      </form>
                    </div>

                    /* -------------------------------- assign to ------------------------------- */
                    <div class="tab-pane fade" id="horizontal-assign-to">
                      <form  method="POST" enctype="multipart/form-data">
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
                        @if(!$checkIfHasClosed)
                          @if (!$checkIfHasDone)
                            <div class="d-flex justify-content-between">
                              <button type="button" class="btn btn-primary" data-action="forwarding" data-route="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" data-name="Assign To"><i class="fa-solid fa-check"></i> Submit</button>
                              @if ($checkIfHasProcess)
                                <button type="button" class="btn btn-danger" data-action="done" data-route="{{ route('admin.ticket.post-done', $ticket->id) }}" data-name="Done"><i class="fa-solid fa-paper-plane"></i> Done</button>
                              @endif
                            </div>
                          @else
                            <button type="button" class="btn btn-danger float-start" data-action="reopen" data-route="{{ route('admin.ticket.post-reopen', $ticket->id) }}" data-name="Reopen">Reopen</button>
                            <button type="button" class="btn btn-danger float-end" data-action="closed" data-route="{{ route('admin.ticket.post-closed', $ticket->id) }}" data-name="Closed">Closed</button>
                          @endif
                        @else
                        @endif
                      </form>
                    </div> --}}
                  </div>
                </div>
              </div>
            </div>
          </div>
        @endif
      @endif
    </div>
    <div class="col-md-4">
      <div class="sticky-top">

        {{-- /* -------------------------------- log -------------------------------- */ --}}
        <div class="card">
          <h5 class="card-header">Log</h5>
          <div class="card-body">
            <div class="mb-3" style="min-height: max-content; max-height: 200px; overflow-y: auto; overflow-x: hidden;">
              <div class="timeline">
                @foreach($timelines as $timeline)
                  <div class="tl-item @if($timeline->status == 1) active @endif">
                    <div class="tl-dot b-danger"></div>
                    <div class="tl-content w-100">
                      <div class="d-flex justify-content-between">
                        <div class="d-flex gap-2">
                          <button type="button" class="btn btn-xs btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#basicModal{{ $timeline->id }}"><i class="fa-solid fa-eye" style="font-size: 9px"></i></button>
                          <div class="fw-bold" style="color: {{ $timeline->activity->color }}">{{ $timeline->activity->after_status ?? $timeline->activity->public_name  }}</div>
                        </div>
                        <div class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($timeline->time_in)->format('d M Y H:i:s') }}</div>
                      </div>
                      <span class="badge @if($timeline->status == 1) bg-primary @else bg-secondary @endif small" style="font-size: 11px!important;">
                        @if($timeline->addedBy->role_id == 4) <span>{{ $timeline->addedBy->role->name }}</span> @else <span>{{ $timeline->addedBy->role->name }}</span> @if($timeline->division_id && $timeline->activity_id == 2) - <span>{{ $timeline->division->name }}</span>@endif @endif
                        @if(!$timeline->addedBy->role_id == 4) @if($timeline->division_id) - <span>{{ $timeline->division->name }}</span>@endif @endif
                        @if($timeline->user_id) - <span>{{ $timeline->user->name }}</span>@endif
                      </span>
                      @if($timeline->read_by)<div style="font-size: 11px;">Read By {{ $timeline->readBy->name }} @if($timeline->read_by && $timeline->readBy->division)- {{ $timeline->readBy->division->name }}@endif</div>@endif
                    </div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>
        </div>

        {{-- /* ---------------------------------- chat ---------------------------------- */ --}}
        <div class="card">
          <h5 class="card-header">Chat</h5>
          <div class="card-body">
            <div class="mb-2 p-2 pb-0 rounded border" style="min-height: min-content; max-height: max-content; background-color: rgba(67,89,113, 0.05);">
              <div class="mb-2" id="scrollable-container" style="min-height: min-content; max-height: 200px; overflow-y: auto; overflow-x: hidden;">

                <div class="mb-2 d-flex gap-2 justify-content-end" id="chatDuplicate" style="display:none !important">
                  <div class="bg-primary text-white rounded-start rounded-top p-2 ms-4">
                    <div class="d-flex justify-content-between mb-2 gap-2">
                      <div style="font-size: 11px;" class="placeTimeChat"></div>
                      <div class="fw-bold small placeNameChat"></div>
                    </div>
                    <div class="small lh-sm placeContentChat" style="font-size: 11px;"></div>
                  </div>
                  <div class="avatar avatar-sm mt-auto">
                    <img src="" class="rounded-circle placeImageChat">
                  </div>
                </div>                
                
                <div class=" mb-2 d-flex gap-2 justify-content-start" id="chatDuplicate2" style="display:none !important">
                  <div class="avatar avatar-sm mt-auto">
                    <img src="" class="rounded-circle placeImageChat">
                  </div>
                  <div class="bg-light border rounded-end rounded-top p-2 me-4">
                    <div class="d-flex justify-content-between mb-2 gap-2">
                      <div class="fw-bold small placeNameChat"></div>
                      <div style="font-size: 11px;" class="placeTimeChat"></div>
                    </div>
                    <div class="small lh-sm placeContentChat" style="font-size: 11px;"></div>
                  </div>
                </div>
                
                @forelse($chats as $chat)
                  @if($chat->user_id == auth()->user()->id)
                    <div class="mb-2 d-flex gap-2 justify-content-end">
                      <div class="bg-primary text-white rounded-start rounded-top p-2 ms-4">
                        <div class="d-flex justify-content-between mb-2 gap-2">
                          <div style="font-size: 11px;">{{ \Carbon\Carbon::parse($chat->created_at)->format('H:i:s') }}</div>
                          <div class="fw-bold small">Me</div>
                        </div>
                        <div class="small lh-sm" style="font-size: 11px;">{{ $chat->content }}</div>
                      </div>
                      <div class="avatar avatar-sm mt-auto">
                        <img src="{{ asset('admin/assets/img/avatars/1.png') }}" class="rounded-circle" />
                      </div>
                    </div>
                  @else
                    <div class="mb-2 d-flex gap-2 justify-content-start">
                      <div class="avatar avatar-sm mt-auto">
                        <img src="{{ asset('admin/assets/img/avatars/1.png') }}" class="rounded-circle" />
                      </div>
                      <div class="bg-light border rounded-end rounded-top p-2 me-4">
                        <div class="d-flex justify-content-between mb-2 gap-2">
                          <div class="fw-bold small">{{ $chat->user->name }}</div>
                          <div style="font-size: 11px;">{{ \Carbon\Carbon::parse($chat->created_at)->format('H:i:s') }}</div>
                        </div>
                        <div class="small lh-sm" style="font-size: 11px;">{{ $chat->content }}</div>
                      </div>
                    </div>
                  @endif
                @empty
                  <div class="bg-light text-center rounded-start rounded-top p-2">
                    <div>This ticket has no conversation</div>
                  </div>
                @endforelse
              </div>
              @if ($checkIfHasForwarding || $checkIfHasProcess)
                <form id="postMessageForm" method="POST" enctype="multipart/form-data">
                  @csrf
                  <input type="hidden" name="ticket_id" value="{{ $ticket->id }}">
                  <div class="mb-2">
                    <textarea id="content" class="form-control" name="content" rows="3" placeholder="Type your message here"></textarea>
                    @error('content')<div class="form-text text-danger">{{ $message }}</div>@enderror
                  </div>
                  <div class="d-flex justify-content-between">
                    <button type="button" onclick="sendMessage()" class="btn btn-primary w-100 mb-2">
                        <i class="fa-solid fa-paper-plane"></i> Send
                    </button>
                  </div>
                </form>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>


{{-- /* ---------------------------- modal detail log ---------------------------- */ --}}
@foreach($timelines as $timeline)
<div class="modal fade" id="basicModal{{ $timeline->id }}" tabindex="-1" style="padding-left: 0px;" aria-modal="true" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel1">{{ $timeline->activity->public_name }}</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <table style="width: 100%;">
          <tbody>
            @if($timeline)
              <tr>
                <td class="align-top" style="width: 25%;">Added By:</td>
                <td><span class="badge bg-primary">{{ $timeline->addedBy->role->name ?? '-' }}</span> {{ $timeline->addedBy->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Forwarding To:</td>
                <td>
                  @if($timeline->addedBy->role_id == 4) - @elseif($timeline->division_id && $timeline->activity_id == 2) <span>{{ $timeline->division->name ?? '-' }}</span>@endif
                  @if($timeline->user_id)- <span>{{ $timeline->user->name ?? '-' }}</span>@endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Time In:</td>
                <td>{{ \Carbon\Carbon::parse($timeline->time_in)->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Time Out:</td>
                <td>{{ $timeline->time_out ? \Carbon\Carbon::parse($timeline->time_out)->format('d M Y H:i:s') : '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Notes:</td>
                <td>{{ $timeline->notes ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Read By:</td>
                <td>{{ $timeline->readBy->name ?? '-' }}@if($timeline->read_by && $timeline->readBy->division)- {{ $timeline->readBy->division->name }}@endif</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Invited Email:</td>
                <td>
                  @forelse ($timeline->actionHistories as $invited)
                    <span class="badge bg-primary" style="text-transform: lowercase;">{{ $invited->email ?? '-' }}</span>
                  @empty
                  -
                  @endforelse
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Created At:</td>
                <td>{{ \Carbon\Carbon::parse($timeline->created_at)->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($timeline->updated_at)->format('d M Y H:i:s') ?? '-' }}</td>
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
@push('scripts')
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

{{-- chat --}}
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

{{-- <script type="text/javascript">
  $(document).ready(function() {
    $("#horizontal-process form, #horizontal-forwarding form, #horizontal-assign-to form").submit(function(event) {
      var activeTabId = $(".list-group-item.active").attr("id");
      $(this).append('<input type="hidden" name="active_tab" value="' + activeTabId + '">');
    });
  });
</script> --}}

<script>
  $(document).on("click", ".list-group-item.list-group-item-action", function() {
    let href = $(this).attr('href');
    $(document).find('.demo-inline-spacing .tab-pane').each(function(idx, item) {
      $(item).find('form').attr('id', '')
      $(item).find('form').find('textarea').each(function(idxinp, iteminp) {
        $(iteminp).val('')
      })
      $(item).find('form').find('select').each(function(idxsel, itemsel) {
        if ($(itemsel).hasClass('select2')) {
          $(itemsel).val(null).trigger('change');
        } else {
          $(itemsel).val('').attr('selected', true);
        }
      })
    })
    $(document).find(href).find('form').attr('id', 'forwarding')
  });
</script>

<script type="text/javascript">
  $('button[data-action]').click(function(event) {
    const button = $(this);
    const action = button.data('action');
    const route = button.data('route');
    const name = button.data('name');

    Swal.fire({
      title: "Are you sure?",
      text: "Are you sure you want to " + name + " this ticket?",
      icon: "warning",
      showCancelButton: true,
      confirmButtonClass: "btn-danger",
      confirmButtonText: "Yes, " + name,
      closeOnConfirm: false
    }).then((result) => {
      if (result.isConfirmed) {
        $('#forwarding').attr('action', route);
        $('#forwarding').submit();
      } else if (result.dismiss === Swal.DismissReason.cancel) {
        Swal.fire('Cancelled', 'Your action has been cancelled.', 'error');
      }
    });
  });
</script>

<?php
$currentUserID = auth()->user()->id;
?>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://js.pusher.com/7.0/pusher.min.js"></script>
<script>
    var pusher = new Pusher('f0f69c0d22ba85c93f21', {
        cluster: 'ap1',
        encrypted: true
    });

    var channel = pusher.subscribe('private-chat.' + '<?php echo $ticket->id; ?>');
    console.log(channel);

    channel.bind('chat-event', function (data) {
      let newMessage = JSON.parse(data.message);

      let html;
      let formattedDate = moment(newMessage.created_at).format('H:mm:ss');
      let currentUserID = '<?php echo json_encode($currentUserID); ?>';

      if (newMessage.user_id === currentUserID) {
          html = $('#chatDuplicate').clone();
      } else {
          html = $('#chatDuplicate2').clone();
      }

      html.find('.placeImageChat').attr('src', newMessage.user.profile_picture);
      html.find('.placeNameChat').text(newMessage.user.name);
      html.find('.placeTimeChat').text(formattedDate);
      html.find('.placeContentChat').html(newMessage.content);
      html.attr('style', '');
      $('#scrollable-container').append(html);
    });

    function clearTextarea() {
        document.getElementById('content').value = '';
    }

    function sendMessage() {
        var content = document.getElementById('content').value;
        var ticketId = document.querySelector('input[name="ticket_id"]').value;
        var userId = "{{ auth()->user()->id }}";

        var formData = {
            ticket_id: ticketId,
            user_id: userId,
            content: content
        };

        $.ajax({
            url: '{{ env("APP_URL_PATRA") }}/api/ticket/post-message',
            type: 'POST',
            data: formData,
            success: function (response) {
                channel.trigger('new-message', {
                    message: 'New message sent'
                });
            },
            error: function (error) {
            }
        });

        clearTextarea();
    }
</script>
@endpush