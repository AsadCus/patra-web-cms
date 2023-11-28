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
        <div>{{ $callHistory->to_number }}</div>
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
        <div>{{ $callHistory->from_number }}</div>
    </div>
    @endif
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">
    @if($callHistory->status == 'incoming')
        <i class="fa-solid fa-arrow-down text-success"></i>
    @elseif($callHistory->status == 'makecall')
        <i class="fa-solid fa-arrow-up text-danger"></i>
    @elseif($callHistory->status == 'transfer')
        <i class="fa-solid fa-shuffle text-primary"></i>
    @endif
    </td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ \Carbon\Carbon::parse($callHistory->created_at)->format('d M Y H:m:s') ?? '-' }}</td>
    <td>
    @if(!$contactPersonTo)
        <button type="button" class="btn btn-sm btn-icon btn-primary" data-bs-toggle="modal" data-bs-target="#addNewContactModal{{ $callHistory->id }}"><i class="fa-solid fa-user-plus"></i></button>
    @endif
    <button type="button" class="btn btn-sm btn-icon btn-danger" id="callingButton" onclick="showCallingModal('{{ $callHistory->from_number }}', {{ $callHistory->id }})"><i class="fa-solid fa-phone"></i></button>
    </td>
</tr>
@endforeach

