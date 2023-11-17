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
    @if(auth()->user()->hasPermission('role-index') || auth()->user()->hasPermission('admin-index') || auth()->user()->hasPermission('operator-index') || auth()->user()->hasPermission('process-owner-index') || auth()->user()->hasPermission('driver-index') || auth()->user()->hasPermission('manager-index'))
    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.role') || str_contains(Route::currentRouteName(), 'admin.admin') || str_contains(Route::currentRouteName(), 'admin.operator') || str_contains(Route::currentRouteName(), 'admin.process-owner') || str_contains(Route::currentRouteName(), 'admin.driver') || str_contains(Route::currentRouteName(), 'admin.manager') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon fa-solid fa-users"></i>
        <div data-i18n="Layouts">Master User</div>
      </a>
      <ul class="menu-sub">
        @if(auth()->user()->hasPermission('role-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.role.index', 'admin.role.create', 'admin.role.show', 'admin.role.edit', 'admin.role.delete']) ? 'active' : '' }}">
          <a href="{{ route('admin.role.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Role And Permission</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('admin-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.admin.index', 'admin.admin.create', 'admin.admin.show', 'admin.admin.edit', 'admin.admin.delete']) ? 'active' : '' }}">
          <a href="{{ route('admin.admin.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Admin</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('operator-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.operator.index', 'admin.operator.create', 'admin.operator.show', 'admin.operator.edit', 'admin.operator.delete']) ? 'active' : '' }}">
          <a href="{{ route('admin.operator.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Operator</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('process-owner-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.process-owner.index', 'admin.process-owner.create', 'admin.process-owner.show', 'admin.process-owner.edit', 'admin.process-owner.delete']) ? 'active' : '' }}">
          <a href="{{ route('admin.process-owner.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Process Owner</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('driver-index'))
          <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.driver.index', 'admin.driver.create', 'admin.driver.show', 'admin.driver.edit', 'admin.driver.delete']) ? 'active' : '' }}">
            <a href="{{ route('admin.driver.index') }}" class="menu-link">
              <div>Driver</div>
            </a>
          </li>
        @endif
        @if(auth()->user()->hasPermission('manager-index'))
          <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.manager.index', 'admin.manager.create', 'admin.manager.show', 'admin.manager.edit', 'admin.manager.delete']) ? 'active' : '' }}">
            <a href="{{ route('admin.manager.index') }}" class="menu-link">
              <div>Manager</div>
            </a>
          </li>
        @endif
      </ul>
    </li>
    @endif
    @if(auth()->user()->hasPermission('division-index') || auth()->user()->hasPermission('vehicle-index') || auth()->user()->hasPermission('source-index') || auth()->user()->hasPermission('category-index'))
      <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.division') || str_contains(Route::currentRouteName(), 'admin.vehicle') || str_contains(Route::currentRouteName(), 'admin.source') || str_contains(Route::currentRouteName(), 'admin.category') ? 'active open' : '' }}">
        <a href="javascript:void(0);" class="menu-link menu-toggle">
          <i class="menu-icon fa-solid fa-database"></i>
          <div>Master Data</div>
        </a>
        <ul class="menu-sub">
          @if(auth()->user()->hasPermission('division-index'))
          <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.division.index', 'admin.division.create', 'admin.division.show', 'admin.division.edit', 'admin.division.delete']) ? 'active' : '' }}">
            <a href="{{ route('admin.division.index') }}" class="menu-link">
              <div>Division</div>
            </a>
          </li>
          @endif
          @if(auth()->user()->hasPermission('vehicle-index'))
          <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.vehicle.index', 'admin.vehicle.create', 'admin.vehicle.show', 'admin.vehicle.edit', 'admin.vehicle.delete']) ? 'active' : '' }}">
            <a href="{{ route('admin.vehicle.index') }}" class="menu-link">
              <div>Vehicle</div>
            </a>
          </li>
          @endif
          @if(auth()->user()->hasPermission('source-index'))
          <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.source.index', 'admin.source.create', 'admin.source.show', 'admin.source.edit', 'admin.source.delete']) ? 'active' : '' }}">
            <a href="{{ route('admin.source.index') }}" class="menu-link">
              <div>Source (Channel)</div>
            </a>
          </li>
          @endif
          @if(auth()->user()->hasPermission('category-index'))
          <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.category.index', 'admin.category.create', 'admin.category.show', 'admin.category.edit', 'admin.category.delete']) ? 'active' : '' }}">
            <a href="{{ route('admin.category.index') }}" class="menu-link">
              <div>Category</div>
            </a>
          </li>
          @endif
        </ul>
      </li>
    @endif
    @if(auth()->user()->hasPermission('ticket-index') || auth()->user()->hasPermission('call-index') || auth()->user()->hasPermission('omni-index') || auth()->user()->hasPermission('ticket-open') || auth()->user()->hasPermission('ticket-forwarding') || auth()->user()->hasPermission('ticket-process') || auth()->user()->hasPermission('ticket-done') || auth()->user()->hasPermission('ticket-closed') || auth()->user()->hasPermission('ticket-reopen'))
    <li class="menu-item {{ str_contains(Route::currentRouteName(), 'admin.ticket') || str_contains(Route::currentRouteName(), 'admin.omni') ? 'active open' : '' }}">
      <a href="javascript:void(0);" class="menu-link menu-toggle">
        <i class="menu-icon fa-solid fa-tags"></i>
        <div data-i18n="Layouts">Ticket</div>
      </a>
      <ul class="menu-sub">
        @if(auth()->user()->hasPermission('ticket-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.index', 'admin.ticket.create', 'admin.ticket.show', 'admin.ticket.edit', 'admin.ticket.delete']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket</div>
          </a>
        </li>
        @endif
        {{-- @if(auth()->user()->hasPermission('call-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.call.index', 'admin.call.create']) ? 'active' : '' }}">
          <a href="{{ route('admin.call.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Call</div>
          </a>
        </li>
        @endif --}}
        @if(auth()->user()->hasPermission('omni-index'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.omni.index', 'admin.omni.create']) ? 'active' : '' }}">
          <a href="{{ route('admin.omni.index') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Omni</div>
          </a>
        </li>
        @endif
        {{-- @if(auth()->user()->hasPermission('ticket-open'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.open']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.open') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Open</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('ticket-forwarding'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.forwarding']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.forwarding') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Forwarding</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('ticket-process'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.process']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.process') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Process</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('ticket-done'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.done']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.done') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Done</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('ticket-closed'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.closed']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.closed') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Closed</div>
          </a>
        </li>
        @endif
        @if(auth()->user()->hasPermission('ticket-reopen'))
        <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.ticket.reopen']) ? 'active' : '' }}">
          <a href="{{ route('admin.ticket.reopen') }}" class="menu-link">
            <div data-i18n="Without navbar">Ticket Re-Open</div>
          </a>
        </li>
        @endif --}}
      </ul>
    </li>
    @endif
    @if(auth()->user()->hasPermission('call-index'))
    <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.call.index']) ? 'active' : '' }}">
      <a href="{{ route('admin.call.index') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-phone"></i>
        <div>Call Management</div>
      </a>
    </li>
    @endif
    @if(auth()->user()->hasPermission('caller-index'))
    <li class="menu-item {{ in_array(Route::currentRouteName(), ['admin.caller.index']) ? 'active' : '' }}">
      <a href="{{ route('admin.caller.index') }}" class="menu-link">
        <i class="menu-icon fa-solid fa-address-book"></i>
        <div>Phone Book</div>
      </a>
    </li>
    @endif
  </ul>
</aside>
