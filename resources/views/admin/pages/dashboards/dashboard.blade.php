@extends('admin.templates.pages')
@section('title')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
  <div class="row mb-3 g-3">
    <div class="col-md-8">
      <div class="card h-100">
        <div class="row h-100 d-flex align-items-end">
          <div class="col-sm-7">
            <div class="card-body 1-00">
              <h5 class="card-title fw-bold">Total Active Ticket</h5>
              <p class="mb-4 text-muted">We have <span class="fw-bold">{{ $activeTicket }} </span> ticket active, be sure to check and process carefully</p>
              <a href="#" class="btn btn-sm btn-primary"><i class="fa-solid fa-tags"></i> Ticket <span class="badge bg-white text-primary">{{ $activeTicket }}</span></a>
              <a href="#" class="btn btn-sm btn-warning"><i class="fa-solid fa-phone"></i> Call <span class="badge bg-white text-primary">{{ $ticketCall }}</span></a>
              <a href="#" class="btn btn-sm btn-danger"><i class="fa-solid fa-chain"></i> Omni <span class="badge bg-white text-primary">{{ $ticketOmni }}</span></a>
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
              <h6 class="card-title m-0 mb-1 fw-bold">{{ $ticketOpen }}</h6>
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
              <h6 class="card-title m-0 mb-1 fw-bold">{{ $ticketForwarding }}</h6>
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
              <h6 class="card-title m-0 mb-1 fw-bold">{{ $ticketProcess }}</h6>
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
              <h6 class="card-title m-0 mb-1 fw-bold">{{ $ticketDone }}</h6>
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
              <h6 class="card-title m-0 mb-1 fw-bold">{{ $ticketClosed }}</h6>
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
              <h6 class="card-title m-0 mb-1 fw-bold">{{ $ticketReopen }}</h6>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row g-3 mb-3">
    <div class="col-md-8">
      <div class="card h-100 mb-3">
        <div class="card-header pb-0">
          <div class="card-title mb-0">
            <h5 class="m-0 me-2">Call</h5>
            <small class="text-muted">{{ \Carbon\Carbon::parse(now())->format('d M Y H:m:s') ?? '-' }}</small>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="row g-3">
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-phone-volume"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Waiting</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-success rounded"><i class="fa-solid fa-phone"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Answered</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-volume-xmark"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Abandoned</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fas fa-arrow-up"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Total</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-danger rounded"><i class="fa-solid fa-phone-slash"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Callblocks</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-info rounded"><i class="fas fa-user"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Agents Busy</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial rounded" style="background-color: #696CFF;"><i class="fa-regular fa-clock"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">AVG Talk Time</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">00:00:00</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-warning rounded"><i class="fa-solid fa-clock-rotate-left"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Waiting Time</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">00:00:00</h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4">
      <div class="card h-100">
        <h5 class="card-header">Call History</h5>
        <div class="card-body p-3 pt-0">
          <div class="table-responsive text-nowrap">
            <table class="table">
              <thead>
                <tr class="text-center">
                  <th>Ticket Code</th>
                  <th>Phone Number</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td style="font-size: 13px">KB3010231</td>
                  <td style="font-size: 13px">081290573256</td>
                  <td><a href="#" class="btn btn-xs btn-outline-info mb-1"><i class="fas fa-share"></i> Detail</a></td>
                </tr>
                <tr>
                  <td style="font-size: 13px">KB3010231</td>
                  <td style="font-size: 13px">081290573256</td>
                  <td><a href="#" class="btn btn-xs btn-outline-info mb-1"><i class="fas fa-share"></i> Detail</a></td>
                </tr>
                <tr>
                  <td style="font-size: 13px">KB3010231</td>
                  <td style="font-size: 13px">081290573256</td>
                  <td><a href="#" class="btn btn-xs btn-outline-info mb-1"><i class="fas fa-share"></i> Detail</a></td>
                </tr>
                <tr>
                  <td style="font-size: 13px">KB3010231</td>
                  <td style="font-size: 13px">081290573256</td>
                  <td><a href="#" class="btn btn-xs btn-outline-info mb-1"><i class="fas fa-share"></i> Detail</a></td>
                </tr>
                <tr>
                  <td style="font-size: 13px">KB3010231</td>
                  <td style="font-size: 13px">081290573256</td>
                  <td><a href="#" class="btn btn-xs btn-outline-info mb-1"><i class="fas fa-share"></i> Detail</a></td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="row g-3 mb-3">
    {{-- <div class="col-md-8">
      <div class="card h-100 mb-3">
        <div class="card-header pb-0">
          <div class="card-title mb-0">
            <h5 class="m-0 me-2">Omni</h5>
            <small class="text-muted">{{ \Carbon\Carbon::parse(now())->format('d M Y H:m:s') ?? '-' }}</small>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="row g-3">
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-primary rounded"><i class="fa-brands fa-telegram"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Telegram</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-success rounded"><i class="fa-brands fa-whatsapp"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">WhatsApp</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
              <div class="col-md-3 mt-0">
                <div class="card shadow-none bg-transparent border border-primary mb-3">
                  <div class="card-body p-3">
                    <div class="avatar flex-shrink-0 mb-1">
                      <span class="avatar-initial bg-danger rounded"><i class="fa-brands fa-instagram"></i></span>
                    </div>
                    <small class="fw-semibold d-block mb-1">Instagram</small>
                    <h6 class="card-title m-0 mb-1 fw-bold">0</h6>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div> --}}
    <div class="col-md-4">
      <div class="card">
        <div class="card-header">
          <div class="card-title mb-0">
            <h5 class="m-0 me-2">Omni Graph</h5>
            <small class="text-muted">Providing a comprehensive view of the overall strategy's effectiveness</small>
          </div>
        </div>
        <div class="card-body">
          <canvas id="doughnutChart" class="mb-4"></canvas>
          <ul class="p-0 m-0">
            @foreach($sources as $source)
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  <span class="avatar-initial rounded" style="background-color: {{ $source->color }};"><i class="fa-brands fa-whatsapp"></i></span>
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
</div>
@endsection
@push('scripts')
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
</script>
@endpush