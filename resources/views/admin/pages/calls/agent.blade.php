@foreach($callHistories as $callHistory)
<tr>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $callHistory->name }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $callHistory->email }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $callHistory->extension }}</td>
</tr>
@endforeach

