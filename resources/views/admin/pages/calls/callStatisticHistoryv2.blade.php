@forelse($callHistories as $callHistory)
  @php
      $contactPersonTo = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', ($callHistory->final_dn ?? $callHistory->dial_number)))->first();
      $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', str_replace('Ext.', '', $callHistory->from_number))->first();
      $userTo = \App\Models\User::where('extension', str_replace('Ext.', '', ($callHistory->final_dn ?? $callHistory->dial_number)))->first();
      $userFrom = \App\Models\User::where('extension', str_replace('Ext.', '', $callHistory->from_number))->first();
  @endphp
  <tr>
      <td class="text-truncate text-center" style="max-width: 300px;">
        @if($callHistory->answered_time != null)
            <span class="badge bg-success"><i class="fa-solid fa-arrow-down"></i></span>
        @elseif($callHistory->reason == 'Failed' or $callHistory->reason == 'Failed_Cancelled' && $callHistory->answered_time == null)
            <span class="badge bg-danger"><i class="fa-solid fa-times"></i></span>
        {{-- @elseif($callHistory->reason == 'transfer')
            <span class="badge bg-primary"><i class="fa-solid fa-shuffle"></i></span> --}}
        @endif
      </td>
      <td class="text-truncate text-center" style="max-width: 300px;">
      @if(!$contactPersonTo)
          {{ $callHistory->final_dn ?? $callHistory->dial_number }}
      @else
        <div class="lh-sm">
            <div>
              @if ($userTo)
                  {{ $userTo->name }}
              @else
                  {{ $contactPersonTo->name }}
              @endif
            </div>
            <div class="small text-muted">{{ $callHistory->final_dn ?? $callHistory->dial_number }}</div>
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
      <td class="text-truncate text-center" style="max-width: 300px;">{!! \Carbon\Carbon::parse($callHistory->created_at)->locale('id')->format('d M Y').'<br>'.\Carbon\Carbon::parse($callHistory->created_at)->format('H:i:s') ?? '-' !!}</td>
  </tr>
@empty
  <tr>
      <td class="text-truncate text-center" style="max-width: 300px;" colspan="5">Empty</td>
  </tr>
@endforelse
