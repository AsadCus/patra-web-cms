@foreach($callHistories as $callHistory)
  @php
      $contactPersonTo = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn)))->first();
      $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', $callHistory->from_no))->first();
      $userTo = \App\Models\User::where('extension', str_replace('Ext.', '', ($callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn)))->first();
      $userFrom = \App\Models\User::where('extension', str_replace('Ext.', '', $callHistory->from_no))->first();
  @endphp
  <tr>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if(($callHistory->final_dn == "7001" || $callHistory->final_dn == "7002" || $callHistory->final_dn == "8000" || $callHistory->final_dn == "" || $callHistory->final_dn == null) && $callHistory->final_dispname == '')
            <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>

        @elseif($callHistory->from_dn == 'QCB')
            <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>

        @elseif($callHistory->time_answered != null && $callHistory->final_dn != "7001" && $callHistory->final_dn != "7002" && $callHistory->final_dn != "8004" && $callHistory->final_dn != "" && $callHistory->final_dn != null)
            <span class="badge bg-success"><i class="fa-solid fa-phone"></i></span>

        @elseif(!strpos($callHistory->from_no, 'Ext.') == 0)
            <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
        @else
            <span class="badge bg-danger"><i class="fa-solid fa-volume-xmark"></i></span>
        @endif

        {{-- @if(($callHistory->final_dn == "7001" || $callHistory->final_dn == "7002" || $callHistory->final_dn == "8000" || $callHistory->final_dn == "" || $callHistory->final_dn == null) && $callHistory->final_dispname == '' && str_contains($callHistory->from_no, 'Ext.') == 0)
            <span class="badge bg-danger"><i class="fa-solid fa-volume-xmark"></i></span>

        @elseif($callHistory->from_dn == 'QCB')
            <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>

        @elseif($callHistory->time_answered != null && $callHistory->final_dn != "7001" && $callHistory->final_dn != "7002" && $callHistory->final_type == 'Line')
            <span class="badge bg-success"><i class="fa-solid fa-phone"></i></span>

        @elseif(str_contains($callHistory->from_no, 'Ext.') == 1)
            <span class="badge bg-danger"><i class="fa-solid fa-arrow-up"></i></span>
        @else
            <span class="badge bg-danger"><i class="fa-solid fa-volume-xmark"></i></span>
        @endif --}}
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if(!$contactPersonFrom)
            {{ str_replace('Ext.', '', $callHistory->from_no) }}
        @else
            <div class="lh-sm">
                <div>
                    @if ($userFrom)
                        {{ $userFrom->name }}
                    @else
                        {{ $contactPersonFrom->name }}
                    @endif
                </div>
                <div class="small text-muted">{{ str_replace('Ext.', '', $callHistory->from_no) }}</div>
            </div>
        @endif
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">
        @if(!$contactPersonTo)
        {{ str_replace('Ext.', '', $callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn) }}
        @else
        <div class="lh-sm">
            <div>
                @if ($userTo)
                    {{ $userTo->name }}
                @else
                    {{ $contactPersonTo->name }}
                @endif
            </div>
            <div class="small text-muted">{{ str_replace('Ext.', '', $callHistory->final_dn == null ? $callHistory->dial_no : $callHistory->final_dn) }}</div>
        </div>
        @endif
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y') ?? '-' }}<br>{{ \Carbon\Carbon::parse($callHistory->created_at)->format('H:m:s') ?? '-' }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">
    @if(!$contactPersonFrom)
        <button type="button" class="btn btn-sm btn-icon btn-primary" id="addContactButton" data-bs-toggle="modal" data-bs-target="#addNewContactModal" onclick="updateModalPhoneNumber('{{ $callHistory->from_no }}')"><i class="fa-solid fa-user-plus"></i></button>
    @endif
        <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->from_no }}', {{ $callHistory->id }})"><i class="fa-solid fa-phone"></i></button>
    </td>
  </tr>
@endforeach
