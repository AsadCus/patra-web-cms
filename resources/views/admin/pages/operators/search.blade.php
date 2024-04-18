<table class="table row-border hover compact mb-3" style="width: 100%;">
    <thead>
    <tr>
        <th>No.</th>
        <th>Name</th>
        <th>Email</th>
        <th>Activity</th>
        <th>Status</th>
        <th>Created At</th>
    </tr>
    </thead>
    <tbody>
    @foreach($operators as $operator)
        <tr>
        <td class="text-truncate" style="max-width: 300px;">{{ $operators->firstItem() + $loop->index }}</td>
        <td class="text-truncate" style="max-width: 300px;">{{ $operator->user->name ?? '-' }}</td>
        <td class="text-truncate" style="max-width: 300px;">{{ $operator->user->email ?? '-' }}</td>
        <td class="text-truncate" style="max-width: 300px;">
            <span class="badge bg-{{ $operator->label->color ?? 'secondary' }}">{{ $operator->label->label ?? 'Offline' }}</span>
        </td>
        <td class="text-truncate" style="max-width: 300px;">
            @if($operator->status == 1)
            <span class="badge bg-primary">Login</span>
            @elseif($operator->status == 0)
            <span class="badge bg-danger">Logout</span>
            @endif
        </td>
        <td class="text-truncate" style="max-width: 300px;">{{ $operator->created_at ?? '-' }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
<div class="float-end">
    {{ $operators->links('pagination::bootstrap-4') }}
</div>
