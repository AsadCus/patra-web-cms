@foreach ($customers as $customer)
<div class="d-flex gap-2 p-2 border getCustomerId" data-customer-id="{{ $customer->customer_id }}">
    <div class="col-2 avatar flex-shrink-0">
        <div class="avatar">
            <img src="{{ $customer->avatar }}" class="w-px-40 h-auto rounded-circle">
        </div>
    </div>
    <div class="col-8">
        <div class="small text-truncate">{{ $customer->name }}</div>
        <div class="small text-truncate">{{ $customer->customerMessages->where('participant_type', 'customer')->last()->text }}</div>
    </div>
    <div class="col-2 text-end">
      <div class="small">
        @if($customer->customerMessages->where('participant_type', 'customer')->last()->created_at->diffInHours(now()) < 24)
          {{ $customer->customerMessages->where('participant_type', 'customer')->last()->created_at->format('H:i') }}
        @else
          {{ $customer->customerMessages->where('participant_type', 'customer')->last()->created_at->format('d/m/y') }}
        @endif
      </div>
      <div class="small text-success">@if($customer->customerMessages->whereNull('read_at')->where('participant_type', 'customer')->count() == 0) @else <span class="badge badge-center rounded-pill bg-primary">{{ $customer->customerMessages->whereNull('read_at')->where('participant_type', 'customer')->count() }} @endif</span></div>
    </div>
</div>
@endforeach
