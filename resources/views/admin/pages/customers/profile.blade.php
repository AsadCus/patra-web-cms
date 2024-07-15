<div class="d-flex">
  <div class="avatar flex-shrink-0 me-3">
    <div class="avatar">
      <img src="{{ $customer->avatar }}" class="w-px-40 h-auto rounded-circle" id="customerProfileButton" data-bs-toggle="modal" data-bs-target="#customerProfileModal">
    </div>
  </div>
  <div>
    <div class="mb-0">{{ $customer->name }}</div>
    <div class="small">{{ $customer->account_uniq_id }}</div>
  </div>
</div>
<div>
  @if($customer->status == 'resolved') @else <button type="button" id="resolve" class="btn btn-danger loadingButton resolveButton">Resolve</button>@endif
  <button type="button" id="addTicket" class="btn btn-primary loadingButton addTicketButton"><i class="fa-solid fa-plus"></i> Add Ticket</button>
</div>
