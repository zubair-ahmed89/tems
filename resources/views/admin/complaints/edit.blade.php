@extends('layouts.admin')

@section('content')

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Update Complaint Status</h2>

```
<form action="{{ route('admin.complaints.update', $complaint->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block font-semibold">Ticket No:</label>
        <input type="text" value="{{ $complaint->ticket_no }}" 
               class="border p-2 w-full bg-gray-100" readonly>
    </div>

    <div class="mb-4">
        <label class="block font-semibold">Current Status:</label>
        <select name="status" class="border p-2 w-full">
            <option value="Pending" {{ $complaint->status == 'Pending' ? 'selected' : '' }}>Pending</option>
            <option value="In Progress" {{ $complaint->status == 'In Progress' ? 'selected' : '' }}>In Progress</option>
            <option value="Resolved" {{ $complaint->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
        </select>
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">
        Update Status
    </button>
</form>
```

</div>
@endsection
