@extends('admin.templates.pages')
@section('title')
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
          <h5 class="mb-0">Customer</h5>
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
                @if (isset($ticket->pemohon->gender))
                    @if($ticket->pemohon->gender == 'men' )
                        Men
                    @elseif($ticket->pemohon->gender == 'women')
                        Women
                    @else
                        -
                    @endif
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
                <td class="align-top" style="width: 25%;">Channel:</td>
                <td>{{ $ticket->detailTicket->source->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Category:</td>
                <td><span class="@if($ticket->subcategory_id) text-muted @endif">{{ $ticket->category->name ?? '-' }}</span>@if($ticket->subcategory_id) - {{ $ticket->subcategory->name ?? '-' }}@endif</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Number Plate:</td>
                <td>{{ $ticket->detailTicket->number_plate ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Driver Code:</td>
                <td>{{ $ticket->detailTicket->driver_code ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Rentang Waktu Pengerjaan:</td>
                <td><span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->isPast() ? 'Time out' : \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->diffForHumans() }}</span> <span class="badge bg-danger">{{ \Carbon\Carbon::parse($ticket->start_time)->addDays($ticket->range_time)->diffForHumans() }}</span></td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Subject:</td>
                <td>{{ $ticket->detailTicket->subject ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Content:</td>
                <td>{{ $ticket->detailTicket->content ?? '-' }}</td>
              </tr>
              @if($ticket->detailTicket->source)
              @php
                $customer = \App\Models\Customer::where('customer_id', $ticket->detailTicket->customer_id)->first();
              @endphp
              <tr>
                <td class="align-top" style="width: 25%;">Conversation History:</td>
                <td>
                  <div class="d-flex justify-content-between border p-3">
                    <div class="d-flex">
                      <div class="avatar flex-shrink-0 me-3">
                        <div class="avatar">
                          <img src="{{ $customer->avatar }}" class="w-px-40 h-auto rounded-circle">
                        </div>
                      </div>
                      <div>
                        <div class="mb-0">{{ $customer->name }}</div>
                        <div class="small small">{{ $customer->account_uniq_id }}</div>
                      </div>
                    </div>

                    @if($customer->channel == 'wa_cloud')
                    <div class="d-flex align-items-center">
                      <div class="badge bg-success"><i class="fa-brands fa-whatsapp"></i> Whatsapp</div>
                    </div>
                    @elseif($customer->channel == 'telegram')
                    <div class="d-flex align-items-center">
                      <div class="badge bg-success"><i class="fa-brands fa-telegram"></i> Telegram</div>
                    </div>
                    @endif
                  </div>
                  <div class="d-flex flex-column gap-2 mb-2 border rounded p-4" style="min-height: 312px; max-height: 312px; overflow-y: scroll;">
                    @foreach($ticket->customerMessages as $customerMessage)
                      @if($customerMessage->participant_type == 'customer')
                        <div class="me-auto">
                          <div class="rounded-0 rounded-top rounded-end bg-white border p-2 small">
                            <div><a href="{{ $customerMessage->url }}" target="_blank">{{ $customerMessage->name }}</a></div>
                            <div>{{ $customerMessage->text }}</div>
                        </div>
                        </div>
                        <div class="small text-start text-muted">{{ $customerMessage->created_at }}</div>
                      @else
                        <div class="ms-auto">
                          <div class="rounded-0 rounded-top rounded-start bg-primary text-white p-2 small">
                            <div><a href="{{ $customerMessage->url }}" target="_blank">{{ $customerMessage->name }}</a></div>
                            <div>{{ $customerMessage->text }}</div>
                        </div>
                        </div>
                        <div class="small text-end text-muted">{{ $customerMessage->created_at }}</div>
                      @endif
                    @endforeach
                  </div>
                  <a href="{{ route('admin.chat') }}?customer-id={{ $ticket->detailTicket->customer_id }}" class="btn btn-primary w-100">Go to room chat</a>
                </td>
              </tr>
              @endif
              <tr>
                <td class="align-top" style="width: 25%;">Location:</td>
                <td>
                  @if($ticket->detailTicket->location)
                    <div id="map2" style="height: 400px; width: 100%;"></div>
                  @else
                    -
                  @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Location Details:</td>
                <td>{{ $ticket->detailTicket->location_details ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Attachment:</td>
                <td>
                    @if($ticket->detailTicket->file_upload_id)
                        @forelse($ticket->detailTicket->fileUpload->attachments as $attachment)
                            @if (in_array(pathinfo($attachment->file_name, PATHINFO_EXTENSION), ['png', 'jpg', 'jpeg', 'gif']))
                                <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" data-lightbox="attachment" data-title="{{ $attachment->file_name }}">
                                    <img src="{{ $attachment->file_path . '/' . $attachment->file_hash }}" width="100" height="100" alt="Image">
                                </a>
                            @else
                              <a href="{{ $attachment->file_path . '/' . $attachment->file_hash }}" target="_blank">
                                <img src="{{ asset('document-file-logo.png') }}" width="100" height="100" alt="PDF Logo">
                              </a>
                            @endif
                        @empty
                            -
                        @endforelse
                    @else
                        -
                    @endif
                </td>
              </tr>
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

      @if(in_array(auth()->user()->role_id, [3, 4]))
        @if(!$checkIfHasClosed)
          @if(!$checkIfHasDone || auth()->user()->role_id == 3)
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
                      @if($checkIfHasDone || $checkIfHasClosed || !in_array(auth()->user()->role_id, [3, 4])) list-group-item-secondary @endif
                      "
                      @if($checkIfHasDone || $checkIfHasClosed || !in_array(auth()->user()->role_id, [3, 4])) @disabled(true) @endif
                      id="process-list-item" data-bs-toggle="list" href="#horizontal-assign-to">Assign To</a>

                      {{-- /* ---------------------------------- done ---------------------------------- */ --}}
                      <a class="list-group-item list-group-item-action
                      @if(!$checkIfHasProcessUserId || auth()->user()->role_id != 4) list-group-item-secondary @endif
                      "
                      @if(!$checkIfHasProcessUserId || auth()->user()->role_id != 4) @disabled(true) @endif
                      id="process-list-item" data-bs-toggle="list" href="#horizontal-done">Done</a>

                      {{-- /* --------------------------------- reopen --------------------------------- */ --}}
                      <a class="list-group-item list-group-item-action
                      @if(!$checkIfHasDone || auth()->user()->role_id != 3) list-group-item-secondary @endif
                      "
                      @if(!$checkIfHasDone || auth()->user()->role_id != 3) @disabled(true) @endif
                      id="process-list-item" data-bs-toggle="list" href="#horizontal-reopen">Reopen</a>

                      {{-- /* --------------------------------- closed --------------------------------- */ --}}
                      <a class="list-group-item list-group-item-action
                      @if($checkIfHasForwarding || auth()->user()->role_id != 3) list-group-item-secondary @elseif($checkIfHasProcess && auth()->user()->role_id == 3) @endif
                      "
                      @if($checkIfHasForwarding || auth()->user()->role_id != 3) @disabled(true) @elseif($checkIfHasProcess && auth()->user()->role_id == 3) @endif
                      id="process-list-item" data-bs-toggle="list" href="#horizontal-closed">Close</a>

                  </div>
                  <div class="tab-content p-0 mt-0">

                      {{-- /* --------------------------------- process -------------------------------- */ --}}
                      <div class="tab-pane fade active show" id="horizontal-process">
                      <form id="process" action="{{ route('admin.ticket.post-process', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                          <label class="form-label" for="">CC (Optional)</label>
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
                          <button type="submit" class="btn btn-primary" id="processConfirmation" data-process="Process"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                      </div>

                      {{-- /* --------------------------------- forwarding -------------------------------- */ --}}
                      <div class="tab-pane fade" id="horizontal-forwarding">
                      <form id="forwarding" action="{{ route('admin.ticket.post-forwarding', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                          <label class="form-label" for="">CC (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                              @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                              @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                          </div>
                          <div class="mb-3">
                          <label class="form-label" for="">Process Owner <span class="text-danger">*</span></label>
                          <select class="form-select select2" style="width: 100%;" name="division_id" required>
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
                          <button type="submit" class="btn btn-primary" id="processConfirmation" data-process="Forwarding"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                      </div>

                      {{-- /* --------------------------------- assign to -------------------------------- */ --}}
                      <div class="tab-pane fade" id="horizontal-assign-to">
                      <form id="assign-to" action="{{ route('admin.ticket.post-assign-to', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                          <label class="form-label" for="">CC (Optional)</label>
                          <select class="form-select select3" name="emails[]" multiple style="width: 100%;">
                              @foreach($userEmails as $userEmail)
                              <option value="{{ $userEmail->email }}">{{ $userEmail->email }} - {{ $userEmail->name }} @if($userEmail->division_id != null) ({{ $userEmail->division->name }}) @endif</option>
                              @endforeach
                          </select>
                          @error('emails')<div class="form-text text-danger">{{ $message }}</div>@enderror
                          </div>
                          <div class="mb-3">
                          <label class="form-label" for="">Driver <span class="text-danger">*</span></label>
                          <select class="form-select select2" style="width: 100%;" name="user_id" required>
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
                          <button type="submit" class="btn btn-primary" id="processConfirmation" data-process="Assign To"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                      </div>

                      {{-- /* --------------------------------- done -------------------------------- */ --}}
                      <div class="tab-pane fade" id="horizontal-done">
                      <form id="done" action="{{ route('admin.ticket.post-done', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                          <label class="form-label" for="">CC (Optional)</label>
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
                          <button type="submit" class="btn btn-primary" id="processConfirmation" data-process="Done"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                      </div>

                      {{-- /* --------------------------------- reopen -------------------------------- */ --}}
                      <div class="tab-pane fade" id="horizontal-reopen">
                      <form id="reopen" action="{{ route('admin.ticket.post-reopen', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                          <label class="form-label" for="">CC (Optional)</label>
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
                          <button type="submit" class="btn btn-primary" id="processConfirmation" data-process="Reopen"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                      </div>

                      {{-- /* --------------------------------- closed -------------------------------- */ --}}
                      <div class="tab-pane fade" id="horizontal-closed">
                      <form id="closed" action="{{ route('admin.ticket.post-closed', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                          @csrf
                          <div class="mb-3">
                          <label class="form-label" for="">CC (Optional)</label>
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
                          <button type="submit" class="btn btn-primary" id="processConfirmation" data-process="Closed"><i class="fa-solid fa-check"></i> Submit</button>
                      </form>
                      </div>
                  </div>
                  </div>
              </div>
            </div>
          </div>
          @endif
        @endif
      @endif
    </div>
    <div class="col-md-4">
      <div class="sticky-top">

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
                        <div class="text-muted" style="font-size: 11px;">{{ \Carbon\Carbon::parse($timeline->time_in)->timezone('Asia/Jakarta')->format('d M Y H:i:s') }}</div>
                      </div>
                      <span class="badge @if($timeline->status == 1) bg-primary @else bg-secondary @endif small" style="font-size: 11px!important;">
                        @if($timeline->dibuatOleh->role_id == 4) <span>{{ $timeline->dibuatOleh->role->name }}</span> @else <span>{{ $timeline->dibuatOleh->role->name }}</span> @if($timeline->division_id && $timeline->activity_id == 2) - <span>{{ $timeline->division->name }}</span>@endif @endif
                        @if(!$timeline->dibuatOleh->role_id == 4) @if($timeline->division_id) - <span>{{ $timeline->division->name }}</span>@endif @endif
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

        <div class="card">
          <h5 class="card-header">Chat</h5>
          <div class="card-body">
            <div class="mb-2 p-2 pb-0 rounded border" style="min-height: min-content; max-height: max-content; background-color: rgba(67,89,113, 0.05);">
              <div class="@if($checkIfHasOpen || $checkIfHasDone || $checkIfHasClosed) mb-2 @endif" id="scrollable-container" style="min-height: min-content; max-height: 200px; overflow-y: auto; overflow-x: hidden;">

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

                <div class="mb-2 d-flex gap-2 justify-content-start" id="chatDuplicate2" style="display:none !important">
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
                          <div class="fw-bold small" style="font-size: 11px;">{{ $chat->user->name }}</div>
                        </div>
                        <div class="small lh-sm" style="font-size: 11px;">{{ $chat->content }}</div>
                      </div>
                      <div class="avatar avatar-sm mt-auto">
                        @if($chat->user->file_upload_id)
                          <img src="{{ $chat->user->fileUpload->attachments->first()->file_path . '/' . $chat->user->fileUpload->attachments->first()->file_hash }}" class="rounded-circle">
                        @else
                          <img src="{{ asset('admin/assets/img/avatars/default.png') }}" class="rounded-circle">
                        @endif
                      </div>
                    </div>
                  @else
                    <div class="mb-2 d-flex gap-2 justify-content-start">
                      <div class="avatar avatar-sm mt-auto">
                        @if($chat->user->file_upload_id)
                          <img src="{{ $chat->user->fileUpload->attachments->first()->file_path . '/' . $chat->user->fileUpload->attachments->first()->file_hash }}" class="rounded-circle">
                        @else
                          <img src="{{ asset('admin/assets/img/avatars/default.png') }}" class="rounded-circle">
                        @endif
                      </div>
                      <div class="bg-light border rounded-end rounded-top p-2 me-4">
                        <div class="d-flex justify-content-between mb-2 gap-2">
                          <div class="fw-bold small" style="font-size: 11px;">{{ $chat->user->name }}</div>
                          <div style="font-size: 11px;">{{ \Carbon\Carbon::parse($chat->created_at)->format('H:i:s') }}</div>
                        </div>
                        <div class="small lh-sm" style="font-size: 11px;">{{ $chat->content }}</div>
                      </div>
                    </div>
                  @endif
                @empty
                  @if($checkIfHasOpen || $checkIfHasDone || $checkIfHasClosed)
                    <div class="bg-light text-center rounded-start rounded-top p-2">
                      <div>This ticket has no conversation</div>
                    </div>
                  @endif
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
                <td><span class="badge bg-primary">{{ $timeline->dibuatOleh->role->name ?? '-' }}</span> {{ $timeline->dibuatOleh->name ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Forwarding To:</td>
                <td>
                  @if($timeline->division_id && $timeline->activity_id == 2) <span>{{ $timeline->division->name ?? '-' }}</span> @elseif($timeline->user_id) <span>{{ $timeline->user->name ?? '-' }}</span> @else - @endif
                </td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Time In:</td>
                <td>{{ \Carbon\Carbon::parse($timeline->time_in)->timezone('Asia/Jakarta')->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Time Out:</td>
                <td>{{ $timeline->time_out ? \Carbon\Carbon::parse($timeline->time_out)->timezone('Asia/Jakarta')->format('d M Y H:i:s') : '-' }}</td>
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
                <td>{{ \Carbon\Carbon::parse($timeline->created_at)->timezone('Asia/Jakarta')->format('d M Y H:i:s') ?? '-' }}</td>
              </tr>
              <tr>
                <td class="align-top" style="width: 25%;">Updated At:</td>
                <td>{{ \Carbon\Carbon::parse($timeline->updated_at)->timezone('Asia/Jakarta')->format('d M Y H:i:s') ?? '-' }}</td>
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
function initMap() {
  var latitude = {{ $ticket->detailTicket->lat }};
  var longitude = {{ $ticket->detailTicket->long }};

  // Check if latitude and longitude have valid values
  if (!isNaN(latitude) && !isNaN(longitude)) {
    var myLatLng = {lat: latitude, lng: longitude};

    var map2 = new google.maps.Map(document.getElementById('map2'), {
      center: myLatLng,
      zoom: 14
    });

    var marker = new google.maps.Marker({
      position: myLatLng,
      map: map2,
      title: latitude + ', ' + longitude
    });
  }
}

window.onload = function() {
  initMap();
};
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
    var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
        cluster: "{{env('PUSHER_APP_CLUSTER')}}",
        encrypted: true
    });

    var channel = pusher.subscribe('chat');
    console.log(channel);

    channel.bind('chat-event', function (data) {
      let newMessage = JSON.parse(data.message);
      console.log(newMessage);

      let html;
      let formattedDate = moment(newMessage.created_at).format('H:mm:ss');
      let currentUserID = '<?php echo json_encode($currentUserID); ?>';

      if(newMessage.ticket_id == '{{ $ticket->id }}'){
          if (newMessage.user_id == currentUserID) {
              html = $('#chatDuplicate').clone();
          } else {
              html = $('#chatDuplicate2').clone();
          }
      }

      html.find('.placeImageChat').attr('src', newMessage.user.profile_picture[0].file_path + '/' + newMessage.user.profile_picture[0].file_hash);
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
            url: '{{ env("APP_URL_LOCAL_PATRA") }}/api/ticket/post-message',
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
