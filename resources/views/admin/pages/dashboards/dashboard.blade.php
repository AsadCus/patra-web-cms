@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  @if(auth()->user()->hasPermission('dashboard-ticket'))
    <div class="row mb-3 g-3">
      <div class="col-md-8">
        <div class="card h-100">
          <div class="row h-100 d-flex align-items-end">
            <div class="col-sm-7">
              <div class="card-body 1-00">
                <h1 class="card-title fw-bold"><span id="timeClock"></span></h1>
                <h5 class="card-title fw-bold">Total Active Ticket</h5>
                <p class="mb-4 text-muted">We have <span class="fw-bold"><span id="totalTicket"></span> </span> ticket active, be sure to check and process carefully</p>
                <a href="#" class="btn btn-sm btn-primary"><i class="fa-solid fa-tags"></i> Ticket <span class="badge bg-white text-primary" id="ticketActive"></span></a>
                @if(auth()->user()->role_id != 4)
                  <a href="#" class="btn btn-sm btn-warning"><i class="fa-solid fa-phone"></i> Call <span class="badge bg-white text-primary" id="callActive"></span></a>
                  <a href="#" class="btn btn-sm btn-danger"><i class="fa-solid fa-chain"></i> Omni <span class="badge bg-white text-primary" id="omniActive"></span></a>
                @endif
              </div>
            </div>
            <div class="col-sm-5 text-center text-sm-left d-flex align-items-end">
              <div class="card-body pb-0 px-0 px-md-4">
                <img src="https://demos.themeselection.com/sneat-bootstrap-html-laravel-admin-template-free/demo/assets/img/illustrations/man-with-laptop-light.png" height="140" alt="View Badge User" data-app-dark-img="illustrations/man-with-laptop-dark.png" data-app-light-img="illustrations/man-with-laptop-light.png">
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="row g-3 text-center">
          <div class="col-md-4">
            <div class="card">
              <div class="card-body p-2">
                <div class="avatar flex-shrink-0 mb-1 mx-auto">
                  <span class="avatar-initial rounded" style="background-color: #71DD37;"><i class="fa-solid fa-box"></i></span>
                </div>
                <small class="fw-semibold d-block mb-1">Open</small>
                <h6 class="card-title m-0 mb-1 fw-bold" id="open"></h6>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body p-2">
                <div class="avatar flex-shrink-0 mb-1 mx-auto">
                  <span class="avatar-initial rounded" style="background-color: #03C3EC;"><i class="fa-solid fa-share"></i></span>
                </div>
                <small class="fw-semibold d-block mb-1">Forwarding</small>
                <h6 class="card-title m-0 mb-1 fw-bold" id="forwarding"></h6>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body p-2">
                <div class="avatar flex-shrink-0 mb-1 mx-auto">
                  <span class="avatar-initial rounded" style="background-color: #FFAB00;"><i class="fa-solid fa-box-open"></i></span>
                </div>
                <small class="fw-semibold d-block mb-1">Process</small>
                <h6 class="card-title m-0 mb-1 fw-bold" id="process"></h6>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body p-2">
                <div class="avatar flex-shrink-0 mb-1 mx-auto">
                  <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fas fa-check"></i></span>
                </div>
                <small class="fw-semibold d-block mb-1">Done</small>
                <h6 class="card-title m-0 mb-1 fw-bold" id="done"></h6>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body p-2">
                <div class="avatar flex-shrink-0 mb-1 mx-auto">
                  <span class="avatar-initial rounded" style="background-color: #8592A3;"><i class="fas fa-lock"></i></span>
                </div>
                <small class="fw-semibold d-block mb-1">Closed</small>
                <h6 class="card-title m-0 mb-1 fw-bold" id="closed"></h6>
              </div>
            </div>
          </div>
          <div class="col-md-4">
            <div class="card">
              <div class="card-body p-2">
                <div class="avatar flex-shrink-0 mb-1 mx-auto">
                  <span class="avatar-initial rounded" style="background-color: #FF3E1D;"><i class="fa-solid fa-arrows-rotate"></i></span>
                </div>
                <small class="fw-semibold d-block mb-1">Reopen</small>
                <h6 class="card-title m-0 mb-1 fw-bold" id="reopen"></h6>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif
  @if(auth()->user()->hasPermission('dashboard-call'))
    <div class="divider">
      <div class="divider-text">Call</div>
    </div>
    <div class="row g-3">
        <div class="col-md-6">
          <div class="card h-100 mb-3">
            <div class="card-header pb-0">
              <h5 class="mb-2 me-2">Call Statistics</h5>
              <p class="small text-muted">This includes details such as the number of calls made or received, call duration, and frequency of communication.</p>
            </div>
            <div class="card-body">
              <div class="row">
                <div class="row g-3">
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#waiting">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-phone-volume"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">Waiting</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="waitingCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#answered">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-success rounded"><i class="fa-solid fa-phone"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">Answered</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="answeredCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#abandoned">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-volume-xmark"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">Abandoned</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="abandonedCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
                      <div class="card-body p-3">
                        <a href="{{ route('admin.call.history.index') }}">
                          <div class="avatar flex-shrink-0 mb-1">
                            <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-solid fa-tag"></i></span>
                          </div>
                        </a>
                        <small class="fw-semibold d-block mb-1">Total</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="totalCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#callback">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-info rounded"><i class="fa-solid fa-rotate-left"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">Callback</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="callbackCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#agentsBusy">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-info rounded"><i class="fas fa-user"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">Agents Busy</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="agentBusyCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3" data-bs-toggle="modal" data-bs-target="#outbound">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-arrow-up"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">Outbound Call</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="outboundCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-regular fa-clock"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">AVG Talk Time</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="avgTalkTimeCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="card h-100 shadow-none bg-transparent border border-primary mb-3">
                      <div class="card-body p-3">
                        <div class="avatar flex-shrink-0 mb-1">
                          <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-clock-rotate-left"></i></span>
                        </div>
                        <small class="fw-semibold d-block mb-1">AVG Waiting Time</small>
                        <h6 class="card-title m-0 mb-1 fw-bold" id="waitingTimeCallStatistics"></h6>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-6">
          <div class="card h-100">
            <div class="card-header pb-0">
              <h5 class="mb-2 me-2">Call Histories</h5>
              <p class="small text-muted">This includes details such as the date, time, and duration of calls, along with contact information for the parties involved.</p>
            </div>
            <div class="card-body p-3 pt-0">
              <div class="table-responsive text-nowrap">
                <table class="table row-border" style="width: 100%;">
                  <thead>
                    <tr>
                      <th class="text-center">Status</th>
                      <th class="text-center">From Number</th>
                      <th class="text-center">To Number</th>
                      <th class="text-center">Entry Time</th>
                    </tr>
                  </thead>
                  <tbody id="callHistoryWithoutAction"></tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
  @endif
  @if(auth()->user()->hasPermission('dashboard-omni'))
    <div class="divider">
      <div class="divider-text">Omni</div>
    </div>
    <div class="row g-3 mb-3">
      <div class="col-md-4">
        <div class="card">
          <h5 class="card-header">Omni Graph</h5>
          <div class="card-body">
            <canvas id="doughnutChart" class="mb-4"></canvas>
            <ul class="p-0 m-0">
              @foreach($sources as $source)
                <li class="d-flex mb-4 pb-1">
                  <div class="avatar flex-shrink-0 me-3">
                    <span class="avatar-initial rounded" style="background-color: {{ $source->color }};">{!! $source->icon->svg !!}</span>
                  </div>
                  <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                    <div class="me-2">
                      <small class="text-muted d-block mb-1">Channel</small>
                      <h6 class="mb-0">{{ $source->name }}</h6>
                    </div>
                    <div class="user-progress d-flex align-items-center gap-1">
                      <h6 class="mb-0">{{ optional($source->tickets)->count() ?? 0 }}</h6>
                    </div>
                  </div>
                </li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <h5 class="card-header">Omni</h5>
          <div class="card-body">
            <ul class="p-0 m-0">
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-success"><i class="fas fa-arrow-up"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Ticket</small>
                    <h6 class="mb-0">Open</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">{{ $ticketOmniOpen }}</h6>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-info"><i class="fas fa-share"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Ticket</small>
                    <h6 class="mb-0">Forwarding</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">{{ $ticketOmniForwarding }}</h6>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-warning"><i class="fas fa-box-open"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Ticket</small>
                    <h6 class="mb-0">Process</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">{{ $ticketOmniProcess }}</h6>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-primary"><i class="fas fa-check"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Ticket</small>
                    <h6 class="mb-0">Done</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">{{ $ticketOmniDone }}</h6>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-secondary"><i class="fas fa-lock"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Ticket</small>
                    <h6 class="mb-0">Closed</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">{{ $ticketOmniClosed }}</h6>
                  </div>
                </div>
              </li>
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded bg-danger"><i class="fas fa-arrows-rotate"></i></span>
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <small class="text-muted d-block mb-1">Ticket</small>
                    <h6 class="mb-0">Reopen</h6>
                  </div>
                  <div class="user-progress d-flex align-items-center gap-1">
                    <h6 class="mb-0">{{ $ticketOmniReopen }}</h6>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <h5 class="card-header">Ticket</h5>
          <div class="card-body p-3 pt-0">
            <div class="table-responsive text-nowrap">
              <table class="table">
                <thead>
                  <tr class="text-center">
                    <th>Ticket Code</th>
                    <th>Channel</th>
                    <th>Email</th>
                    <th>Actions</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($ticketOmniHistories as $ticketOmniHistory)
                    <tr>
                      <td style="font-size: 13px">{{ $ticketOmniHistory->ticket_code }}</td>
                      <td style="font-size: 13px"><span class="badge bg-primary small" style="text-transform: none">{{ $ticketOmniHistory->detailTicket->source->name }}</span></td>
                      <td style="font-size: 13px">{{ $ticketOmniHistory->pemohon->email }}</td>
                      <td><a href="#" class="btn btn-xs btn-outline-info mb-1"><i class="fas fa-share"></i> Detail</a></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
  @endif
</div>

{{-- waiting --}}
<div class="modal fade" id="waiting" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Waiting</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="waitingCallStatisticHistories">
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- answered --}}
<div class="modal fade" id="answered" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Answered</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="answeredCallStatisticHistories">
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- abandoned --}}
<div class="modal fade" id="abandoned" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Abandoned</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="abandonedCallStatisticHistories">
            </tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- callback --}}
<div class="modal fade" id="callback" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Callback</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="callbackCallStatisticHistories"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- agents busy --}}
<div class="modal fade" id="agentsBusy" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Agents Busy</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">No.</th>
                <th class="text-center">Name</th>
                <th class="text-center">Email</th>
                <th class="text-center">Extension</th>
              </tr>
            </thead>
            <tbody id="agentBusyCallStatisticHistories"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

{{-- outbound call --}}
<div class="modal fade" id="outbound" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Outbound Call</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th class="text-center">Status</th>
                <th class="text-center">To Number</th>
                <th class="text-center">From Number</th>
                <th class="text-center">Incoming Date</th>
              </tr>
            </thead>
            <tbody id="outboundCallStatisticHistories"></tbody>
          </table>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>
@endsection
@push('scripts')
  @include('admin.templates.scripts.calls')
  @include('admin.templates.scripts.components')
  @include('admin.templates.scripts.pushers')
  <script>
    $(document).ready(function() {
      var ctx = document.getElementById('doughnutChart').getContext('2d');
      var chartData = @json($chartData);

      var myChart = new Chart(ctx, {
          type: 'bar',
          data: {
              labels: chartData.labels,
              datasets: [{
                label: 'Chart Title',
                data: chartData.values,
                backgroundColor: chartData.backgroundColor,
              }]
          },
          options: {
            responsive: true,
            plugins: {
              legend: {
                position: '',
              }
            }
          }
      });
    });


    // var channel = pusher.subscribe("chat");
    // channel.bind("chat-event", (data) => {

    // });
</script>
<script>
  var pusher = new Pusher("{{env('PUSHER_APP_KEY')}}", {
    cluster: "{{env('PUSHER_APP_CLUSTER')}}",
  });

  $(document).ready(function() {
      $.ajax({
          url: "{{ env("APP_URL_PATRA") }}/api/v2/dashboard",
          type: 'GET',
          success: function(response) {
            console.log(response);
            $('#totalTicket').text(response.data.total_ticket);
            $('#ticketActive').text(response.data.ticket.total);
            $('#callActive').text(response.data.ticket_call.total);
            $('#omniActive').text(response.data.ticket_omni.total);
            $('#open').text(response.data.ticket.status.open);
            $('#forwarding').text(response.data.ticket.status.forwarding);
            $('#process').text(response.data.ticket.status.process);
            $('#done').text(response.data.ticket.status.done);
            $('#closed').text(response.data.ticket.status.closed);
            $('#reopen').text(response.data.ticket.status.reopen);
            $('#waitingCallStatistics').text(response.data.call.status.waiting);
            $('#answeredCall').text(response.data.call.status.answered);
            $('#abandonedCall').text(response.data.call.status.abandoned);
            $('#totalCall').text(response.data.call.total);
            $('#callBlocksCall').text(response.data.call.status.call_back);
            $('#agentBusyCall').text(response.data.call.status.agent_busy);
            $('#avgTalkTimeCall').text(response.data.call.status.avg_talk_time);
            $('#waitingTimeCall').text(response.data.call.status.waiting_time);
            $('#outboundCallCall').text(response.data.call.status.outbound_call);

            /* -------------------------------------------------------------------------- */
            /*                               call histories                               */
            /* -------------------------------------------------------------------------- */
            $('#listCall').empty();
            var maxDisplayedItems = 10;

            console.log(response.data);

            response.data.call.data.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#listCall').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                   waiting                                  */
            /* -------------------------------------------------------------------------- */
            $('#tbodyWaiting').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_waitings.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyWaiting').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                  answered                                  */
            /* -------------------------------------------------------------------------- */
            $('#tbodyAnswered').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_answered.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyAswered').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                  abandoned                                 */
            /* -------------------------------------------------------------------------- */
            $('#tbodyAbandoned').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_abandoned.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyAbandoned').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                  callback                                  */
            /* -------------------------------------------------------------------------- */
            $('#tbodyCallback').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_call_back.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyCallback').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                 agent busy                                 */
            /* -------------------------------------------------------------------------- */
            $('#tbodyAgentBusy').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_agent_busy.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyAgentBusy').append(row);
            });

            /* -------------------------------------------------------------------------- */
            /*                                outbound call                               */
            /* -------------------------------------------------------------------------- */
            $('#tbodyOutbondCall').empty();
            var maxDisplayedItems = 10;

            response.data.call.status.data_outbound_call.slice(0, maxDisplayedItems).forEach(function(call) {
                var createdAtDate = new Date(call.created_at);
                var formattedDate = formatDate(createdAtDate);

                var row = '<tr class="text-center">' +
                    '<td>' + call.from_number + '</td>' +
                    '<td>' + call.to_number + '</td>' +
                    '<td>' + formattedDate + '</td>' +
                    '</tr>';

                $('#tbodyOutbondCall').append(row);
            });

            function formatDate(date) {
                var months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                var day = date.getDate();
                var month = months[date.getMonth()];
                var year = date.getFullYear();
                var hours = ('0' + date.getHours()).slice(-2);
                var minutes = ('0' + date.getMinutes()).slice(-2);
                var seconds = ('0' + date.getSeconds()).slice(-2);

                var formattedDate = day + ' ' + month + ' ' + year + ' ' + hours + ':' + minutes + ':' + seconds;

                return formattedDate;
            }
          },
          error: function(error) {
            console.log(error);
          }
      });
  });
</script>
@endpush
