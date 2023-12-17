<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo text-center justify-content-center">
      <img src="{{ asset('PRIMA.png') }}" width="150" alt="">
    </div>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
      @if(auth()->user()->hasPermission('dashboard'))
      <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.dashboard']) ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}" class="menu-link">
          <i class="menu-icon fa-solid fa-dashboard"></i>
          <div>Dashboard</div>
        </a>
      </li>
      @endif
      @if(auth()->user()->hasPermission('call-index'))
      <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.call.index']) ? 'active' : '' }}">
        <a href="{{ route('admin.call.index') }}"  class="menu-link">
          <i class="menu-icon fa-solid fa-phone"></i>
          <div>Call Management</div>
        </a>
      </li>
      @endif
      @if(auth()->user()->hasPermission('call-history'))
      <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.call.history.index']) ? 'active' : '' }}">
        <a href="{{ route('admin.call.history.index') }}" class="menu-link">
          <i class="menu-icon fa-solid fa-clock-rotate-left"></i>
          <div>Call History</div>
        </a>
      </li>
      @endif
      @if(auth()->user()->hasPermission('contact-index'))
      <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.contact.index']) ? 'active' : '' }}">
        <a href="{{ route('admin.contact.index') }}" class="menu-link">
          <i class="menu-icon fa-solid fa-address-book"></i>
          <div>Contacts</div>
        </a>
      </li>
      @endif
    </ul>
  </aside>
