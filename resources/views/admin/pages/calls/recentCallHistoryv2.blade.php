@foreach($callHistories as $callHistory)
  @php
      $contactPersonTo = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_number : $callHistory->final_dn)))->first();
      $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', $callHistory->from_number))->first();
      $userTo = \App\Models\User::where('extension', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_number : $callHistory->final_dn)))->first();
      $userFrom = \App\Models\User::where('extension', str_replace('Ext.', '', $callHistory->from_number))->first();
  @endphp
  <tr>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if($callHistory->answered_time != null)
            <span class="badge bg-success"><i class="fa-solid fa-arrow-down"></i></span>
        @endif

        {{-- @if(strpos($callHistory->from_number, 'Ext.') !== false && $callHistory->answered_time == null)
            <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
        @endif --}}

        @if($callHistory->reason == 'Failed' or $callHistory->reason == 'Failed_Cancelled' && $callHistory->answered_time == null)
            <span class="badge bg-warning"><i class="fa-solid fa-times"></i></span>
        @endif

    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if(!$contactPersonFrom)
            {{ str_replace('Ext.', '', $callHistory->from_number) }}
        @else
            <div class="lh-sm">
                <div>
                    @if ($userFrom)
                        {{ $userFrom->name }}
                    @else
                        {{ $contactPersonFrom->name }}
                    @endif
                </div>
                <div class="small text-muted">{{ str_replace('Ext.', '', $callHistory->from_number) }}</div>
            </div>
        @endif
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if(!$contactPersonTo)
        {{ str_replace('Ext.', '', $callHistory->final_dn == null ? $callHistory->dial_number : $callHistory->final_dn) }}
        @else
        <div class="lh-sm">
            <div>
                @if ($userTo)
                    {{ $userTo->name }}
                @else
                    {{ $contactPersonTo->name }}
                @endif
            </div>
            <div class="small text-muted">{{ str_replace('Ext.', '', $callHistory->final_dn == null ? $callHistory->dial_number : $callHistory->final_dn) }}</div>
        </div>
        @endif
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">
    @if(!$contactPersonFrom)
        <button type="button" class="btn btn-sm btn-icon btn-primary" id="addContactButton" data-bs-toggle="modal" data-bs-target="#addNewContactModal" onclick="updateModalPhoneNumber('{{ $callHistory->from_number }}')"><i class="fa-solid fa-user-plus"></i></button>
    @endif
        <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->to_number }}', {{ $callHistory->id }})"><i class="fa-solid fa-phone"></i></button>
    </td>
  </tr>
@endforeach
