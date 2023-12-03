@foreach($callHistories as $callHistory)
  @php
      $contactPersonTo = \App\Models\ContactPerson::where('phone_number', $callHistory->to_number)->first();
      $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', $callHistory->from_number)->first();
      $userTo = \App\Models\User::where('extension', $callHistory->to_number)->first();
      $userFrom = \App\Models\User::where('extension', $callHistory->from_number)->first();
  @endphp
  <tr>
      <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
      <td class="text-truncate text-center" style="max-width: 300px;">
        @if($callHistory->status == 'incoming')
            <span class="badge bg-success"><i class="fa-solid fa-arrow-down"></i></span>
        @elseif($callHistory->status == 'makecall')
          @if($callHistory->ref_id)
            <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>
          @else
            <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
          @endif
        @elseif($callHistory->status == 'transfer')
            <span class="badge bg-primary"><i class="fa-solid fa-shuffle"></i></span>
        @endif
      </td>
      <td class="text-truncate text-center" style="max-width: 300px;">
      @if(!$contactPersonTo)
          {{ $callHistory->to_number }}
      @else
        <div class="lh-sm">
            <div>
              @if ($userTo)
                  {{ $userTo->name }}
              @else
                  {{ $contactPersonTo->name }}
              @endif
            </div>
            <div class="small text-muted">{{ $callHistory->to_number }}</div>
        </div>
      @endif
      </td>
      <td class="text-truncate text-center" style="max-width: 300px;">
      @if(!$contactPersonFrom)
          {{ $callHistory->from_number }}
      @else
        <div class="lh-sm">
            <div>
                @if ($userFrom)
                    {{ $userFrom->name }}
                @else
                    {{ $contactPersonFrom->name }}
                @endif
            </div>
            <div class="small text-muted">{{ $callHistory->from_number }}</div>
        </div>
      @endif
      </td>
      <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
      <td class="text-truncate text-center" style="max-width: 300px;">
        @if(!$contactPersonTo)
          <button type="button" class="btn btn-sm btn-icon btn-primary" id="addContactButton" data-bs-toggle="modal" data-bs-target="#addNewContactModal" data-phone-number="{{ $callHistory->to_number }}"><i class="fa-solid fa-user-plus"></i></button>
        @endif
        <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->from_number }}', {{ $callHistory->id }})"><i class="fa-solid fa-phone"></i></button>
      </td>
  </tr>
@endforeach

