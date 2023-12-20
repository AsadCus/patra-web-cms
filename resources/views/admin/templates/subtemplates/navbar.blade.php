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
    <div class="navbar-nav align-items-center"><span class="badge bg-primary" style="text-transform: capitalize"><i class="fa fa-calendar-day"></i>&nbsp; {{ \Carbon\Carbon::now()->format('l, d M Y') }}</span></div>
    <ul class="navbar-nav flex-row align-items-center ms-auto gap-3">
      {{-- <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
          <button type="button" class="btn text-nowrap d-inline-block me-3">
            <i class="fa-solid fa-bell"></i>
            <span class="badge rounded-pill bg-danger badge-notifications">10</span>
          </button>
        </a>
        <ul class="dropdown-menu dropdown-menu-end" id="notification-dropdown" style="min-width: 300px; max-width: 300px; min-height: 400px; max-height: 400px; overflow: scroll;">
          <li>
            <a class="dropdown-item px-2 py-0" href="#">
              <div class="d-flex">
                <div class="flex-grow-1 lh-sm">
                  <div class="fw-semibold d-block small">{{ auth()->user()->name }}</div>
                  <div class="text-muted small">Lorem ipsum dolor sit amet consectetur...</div>
                </div>
              </div>
            </a>
          </li>
          <li>
            <div class="dropdown-divider"></div>
          </li>
        </ul>
      </li> --}}
      <li class="nav-item lh-1">{{ auth()->user()->name }} @if(auth()->user()->division_id != null)- {{ auth()->user()->division->name }}@endif <label class="badge badge-xs bg-{{ $lastLogAuth->label->color ?? ''}}">{{ $lastLogAuth->label->label ?? ''}}</label></li>
      <li class="nav-item navbar-dropdown dropdown-user dropdown">
        <a class="nav-link dropdown-toggle hide-arrow" href="javascript:void(0);" data-bs-toggle="dropdown">
          <div class="avatar avatar-{{ $lastLogAuth->label->status_label ?? ''}}">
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

            <form id="setStatusForm" action="{{ route('admin.status') }}" method="POST">
                @csrf
                <input type="hidden" name="label_id" id="labelIdInput">
            </form>

            @foreach(\App\Models\Label::where('status', 1)->whereNotIn('label', ['Offline'])->get() as $label)
                <li>
                    <button class="dropdown-item setStatus" data-id_status="{{ $label->default_label }}" data-label="{{ $label->label }}" data-color="{{ $label->color }}" data-id="{{ $label->id }}" @if($label->id == $lastLogAuth->label_id) @disabled(true) @endif>
                    <i class="fa-solid fa-square-full text-{{ $label->color }} me-2"></i>
                    <span class="align-middle">{{ $label->label }}</span>
                    </button>
                </li>
            @endforeach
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
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const setStatusButtons = document.querySelectorAll('.setStatus');

        setStatusButtons.forEach(button => {
            button.addEventListener('click', function () {
                const labelId = this.getAttribute('data-id');

                document.getElementById('labelIdInput').value = labelId;

                document.getElementById('setStatusForm').submit();
            });
        });
    });

    $(document).on("click", ".setStatus", function() {
        let status = $(this).attr('data-id_status')
        let color = $(this).attr('data-color')
        let label = $(this).attr('data-label')
        let colorBfr = $(document).find('.placeLabel').attr('data-color')

        $.ajax({
            url: '{{ env("APP_URL_PATRA") }}/api/v2/setstatus/'+ ext + '/' + status,
            type: 'GET',
            data: {},
            success: function (response) {
                console.log('status berubah', status)
                $(document).find('.placeLabel').removeClass(colorBfr).addClass('bg-' + color).text(label).attr('data-color', 'bg-' + color)
            },
            error: function (error) {
            }
        });
    });

    $.ajax({
      url: '/admin/notification',
      method: 'GET',
      dataType: 'json',
      success: function (data) {
        $('#notification-dropdown').empty();

        $.each(data, function (index, notification) {
          var listItem = '<li>' +
            '<a class="dropdown-item px-2 py-0" href="#">' +
            '<div class="d-flex">' +
            '<div class="flex-grow-1 lh-sm">' +
            '<div class="fw-semibold d-block small">' + notification.user.name + '</div>' +
            '<div class="text-muted small">' + notification.content + '</div>' +
            '</div>' +
            '</div>' +
            '</a>' +
            '</li>';

          $('#notification-dropdown').append(listItem);
        });
      },
      error: function (error) {
        console.error(error);
      }
    });
</script>
@endpush
