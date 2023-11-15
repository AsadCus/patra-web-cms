<nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme" id="layout-navbar">
  <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
    <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
      <i class="bx bx-menu bx-sm"></i>
    </a>
  </div>

  @php
    $lastLogAuth = \App\Models\LogAuth::with('label')->where('user_id', auth()->user()->id)->latest('created_at')->first()
  @endphp

  <div class="navbar-nav-right d-flex align-items-center" id="navbar-collapse">
    <div class="navbar-nav align-items-center">&nbsp;<span class="badge bg-primary" style="text-transform: capitalize"><i class="fa fa-calendar-day"></i>&nbsp; {{ \Carbon\Carbon::now()->format('l, d M Y') }}</span></div>
    <ul class="navbar-nav flex-row align-items-center ms-auto">
      <i class="nav-item lh-1 me-3">{{ auth()->user()->name }} @if(auth()->user()->division_id != null)- {{ auth()->user()->division->name }}@endif <label data-color="bg-success" class="badge badge-xs bg-success placeLabel">{{ $lastLogAuth->label->status_label ?? 'offline'}}</label></i> 
      <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
          <div class="avatar avatar-{{ $lastLogAuth->label->status_label ?? 'offline'}}">
            <img src="{{ asset('admin/assets/img/avatars/default.png') }}" class="w-px-40 h-auto rounded-circle" />
          </div>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li>
            <a class="dropdown-item" href="#">
              <div class="d-flex">
                <div class="flex-grow-1">
                  <span class="fw-semibold d-block">{{ auth()->user()->name }}</span>
                  <small class="text-muted">{{ auth()->user()->email }}</small>
                </div>
              </div>
            </a>
          </li>
          @if(auth()->user()->extension != null)
          <li>
            <div class="dropdown-divider"></div>
          </li>
          <li>
            <button class="dropdown-item setStatus" data-id_status="avail" data-label="Available" data-color="success" disabled>
              <i class="fa-solid fa-square-full text-success me-2"></i>
              <span class="align-middle">Available</span>
            </button>
          </li>
          <li>
            <button class="dropdown-item setStatus" data-id_status="away" data-label="Away" data-color="warning">
              <i class="fa-solid fa-square-full text-warning me-2"></i>
              <span class="align-middle">Away</span>
            </button>
          </li>
          <li>
            <button class="dropdown-item setStatus" data-id_status="oof" data-label="Out Of Office" data-color="dark">
              <i class="fa-solid fa-square-full text-dark me-2"></i>
              <span class="align-middle">Out Of Office</span>
            </button>
          </li>
          <li>
            <button class="dropdown-item setStatus" data-id_status="custom1" data-label="Lunch" data-color="info">
              <i class="fa-solid fa-square-full text-info me-2"></i>
              <span class="align-middle">Lunch</span>
            </button>
          </li>
          <li>
            <button class="dropdown-item setStatus" data-id_status="custom2" data-label="Business Trip" data-color="danger">
              <i class="fa-solid fa-square-full text-danger me-2"></i>
              <span class="align-middle">Business Trip</span>
            </button>
          </li>
          @endif
          <li>
            <div class="dropdown-divider"></div>
          </li>
          <li>
            <a class="dropdown-item" href="{{ route('admin.logout') }}">
              <i class="fa-solid fa-right-from-bracket fs-5 me-2"></i>
              <span class="align-middle">Log Out</span>
            </a>
          </li>
        </ul>
      </li>
    </ul>
  </div>
</nav>