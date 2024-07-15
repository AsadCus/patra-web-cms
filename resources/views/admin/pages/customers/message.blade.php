@foreach ($customer->customerMessages as $customerMessage)
  @if($customerMessage->participant_type == 'customer')
    <div class="d-flex gap-2 me-auto">
      <input class="form-check-input" type="checkbox" value="${customerMessage.id}" id="">
      <div class="rounded-0 rounded-top rounded-end bg-white border p-2 small">{{ $customerMessage->text }}</div>
    </div>
  @elseif($customerMessage->participant_type == 'agent')
    <div class="d-flex gap-2 ms-auto">
      <div class="rounded-0 rounded-top rounded-start bg-primary text-white p-2 small">{{ $customerMessage->text }}</div>
      <input class="form-check-input" type="checkbox" value="${customerMessage.id}" id="">
    </div>
  @endif
@endforeach
