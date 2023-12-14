@foreach($callHistories as $callHistory)
  @php
      $contactPersonTo = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_number : $callHistory->final_dn)))->first();
      $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', $callHistory->from_number))->first();
      $userTo = \App\Models\User::where('extension', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_number : $callHistory->final_dn)))->first();
      $userFrom = \App\Models\User::where('extension', str_replace('Ext.', '', $callHistory->from_number))->first();
  @endphp
  <tr>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if(($callHistory->final_dn == "7001" or $callHistory->final_dn == "7002" or $callHistory->final_dn == "8000") && strpos($callHistory->from_number, 'Ext.') == 0)
            <span class="badge bg-danger"><i class="fa-solid fa-volume-xmark"></i></span>

        @elseif($callHistory->from_dn == 'QCB')
            <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>

        @elseif($callHistory->answered_time != null && ($callHistory->final_dn != "7001" or $callHistory->final_dn != "7002"))
            <span class="badge bg-success"><i class="fa-solid fa-phone"></i></span>

        @elseif(!strpos($callHistory->from_number, 'Ext.') == 1)
            <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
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
    <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y') ?? '-' }}<br>{{ \Carbon\Carbon::parse($callHistory->created_at)->format('H:m:s') ?? '-' }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">
    @if(!$contactPersonFrom)
        <button type="button" class="btn btn-sm btn-icon btn-primary" id="addContactButton" data-bs-toggle="modal" data-bs-target="#addNewContactModal" onclick="updateModalPhoneNumber('{{ $callHistory->from_number }}')"><i class="fa-solid fa-user-plus"></i></button>
    @endif
        <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->to_number }}', {{ $callHistory->id }})"><i class="fa-solid fa-phone"></i></button>
    </td>
  </tr>
@endforeach
