@forelse($callHistories as $callHistory)
  @php
      $contactPersonTo = \App\Models\ContactPerson::where('phone_number', $callHistory->final_number)->first();
      $contactPersonFrom = \App\Models\ContactPerson::where('phone_number', $callHistory->from_no)->first();
      $userTo = \App\Models\User::where('extension', $callHistory->final_number)->first();
      $userFrom = \App\Models\User::where('extension', $callHistory->from_no)->first();
  @endphp
  <tr>
      <td class="text-truncate text-center" style="max-width: 300px;">
        <span class="badge bg-info"><i class="fa-solid fa-rotate-left"></i></span>

      </td>
      <td class="text-truncate text-center" style="max-width: 300px;">
      @if(!$contactPersonTo)
          {{ $callHistory->final_number }}
      @else
        <div class="lh-sm">
            <div>
              @if ($userTo)
                  {{ $userTo->name }}
              @else
                  {{ $contactPersonTo->name }}
              @endif
            </div>
            <div class="small text-muted">{{ $callHistory->final_number }}</div>
        </div>
      @endif
      </td>
      <td class="text-truncate text-center" style="max-width: 300px;">
      @if(!$contactPersonFrom)
          {{ $callHistory->from_no }}
      @else
        <div class="lh-sm">
            <div>
                @if ($userFrom)
                    {{ $userFrom->name }}
                @else
                    {{ $contactPersonFrom->name }}
                @endif
            </div>
            <div class="small text-muted">{{ $callHistory->from_no }}</div>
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
