@extends('layouts.app')

@section('content')

<div class="container">
    <h2>All Complaints</h2>

```
@if(session('success'))
    <div>
        {{ session('success') }}
    </div>
@endif

<table border="1" cellpadding="10">
    <thead>
        <tr>
            <th>Ticket No</th>
            <th>User</th>
            <th>Exchange</th>
            <th>Issue Type</th>
            <th>Priority</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($complaints as $complaint)
            <tr>
                <td>{{ $complaint->ticket_no }}</td>
                <td>{{ $complaint->user->name }}</td>
                <td>{{ $complaint->exchange->name }}</td>
                <td>{{ $complaint->issue_type }}</td>
                <td>{{ $complaint->priority }}</td>
                <td>{{ $complaint->status }}</td>
                <td>
                    <a href="{{ route('admin.complaints.edit', $complaint->id) }}">
                        Edit Status
                    </a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
```

</div>
@endsection
