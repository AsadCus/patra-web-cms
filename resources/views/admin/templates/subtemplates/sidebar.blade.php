<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <img src="{{ asset('PRIMA.png') }}" width="150" alt="">
  </div>
  <div class="menu-inner-shadow"></div>
  <ul class="menu-inner py-1">
    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.dashboard') ? 'active' : '' }}">
      <a href="{{ route('admin.dashboard') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-database"></i>
        <div data-i18n="Analytics">Dashboard</div>
      </a>
    </li>
    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.admin') || str_contains(Route::currentRouteName(), 'admin.operator') || str_contains(Route::currentRouteName(), 'admin.role-and-permission') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon fa-solid fa-user"></i>
        <div data-i18n="Layouts">Master User</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.role-and-permission') ? 'active' : '' }}">
          <a href="{{ route('admin.role-and-permission.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Role And Permission</div>
          </a>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.admin') ? 'active' : '' }}">
          <a href="{{ route('admin.admin.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Admin</div>
          </a>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.operator') ? 'active' : '' }}">
          <a href="{{ route('admin.operator.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Operator</div>
          </a>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.process-owner') ? 'active' : '' }}">
          <a href="{{ route('admin.process-owner.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Process Owner</div>
          </a>
        </li>
      </ul>
    </li>
    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.vehicle') || str_contains(Route::currentRouteName(), 'admin.driver') || str_contains(Route::currentRouteName(), 'admin.category') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon fa-solid fa-star"></i>
        <div data-i18n="Layouts">Master Data</div>
      </a>
      <ul class="menu-sub">
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.vehicle') ? 'active' : '' }}">
          <a href="{{ route('admin.vehicle.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Vehicle</div>
          </a>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.driver') ? 'active' : '' }}">
          <a href="{{ route('admin.driver.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Driver</div>
          </a>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.category') ? 'active' : '' }}">
          <a href="{{ route('admin.category.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Kategori Tiket</div>
          </a>
        </li>
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.division') ? 'active' : '' }}">
          <a href="{{ route('admin.division.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Division</div>
          </a>
        </li>
      </ul>
    </li>
    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.ticket') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon fa-solid fa-tag"></i>
        <div data-i18n="Layouts">Ticket</div>
      </a>
      <ul class="menu-sub">
        
        <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.ticket') ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket</div>
          </a>
        </li>
      </ul>
    </li>
  </ul>
</aside>