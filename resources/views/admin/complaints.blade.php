@extends('layouts.admin')

@section('content')

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">All Complaints</h2>

```
<table class="w-full border border-gray-300">
    <thead>
        <tr class="bg-gray-200">
            <th class="p-2">Ticket No</th>
            <th class="p-2">User</th>
            <th class="p-2">Exchange</th>
            <th class="p-2">Issue Type</th>
            <th class="p-2">Priority</th>
            <th class="p-2">Status</th>
            <th class="p-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($complaints as $complaint)
        <tr class="border">
            <td class="p-2">{{ $complaint->ticket_no }}</td>
            <td class="p-2">{{ $complaint->user->name }}</td>
            <td class="p-2">{{ $complaint->exchange->name }}</td>
            <td class="p-2">{{ $complaint->issue_type }}</td>
            <td class="p-2">{{ $complaint->priority }}</td>
            <td class="p-2">{{ $complaint->status }}</td>
            <td class="p-2">
                <a href="{{ route('admin.complaints.edit', $complaint->id) }}"
                   class="bg-blue-500 text-white px-3 py-1 rounded">
                   Edit
                </a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
```

</div>
@endsection
