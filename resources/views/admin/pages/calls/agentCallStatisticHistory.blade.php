@forelse($agents as $agent)
<tr>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $loop->iteration }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $agent->name }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $agent->email }}</td>
    <td class="text-truncate text-center" style="max-width: 300px;">{{ $agent->extension }}</td>
</tr>
@empty
<tr>
    <td class="text-truncate text-center" style="max-width: 300px;" colspan="4">Empty</td>
</tr>
@endforelse
