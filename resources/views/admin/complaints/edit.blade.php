@extends('layouts.admin')

@section('content')

<div class="container mx-auto p-6">
    <h2 class="text-2xl font-bold mb-4">Update Complaint</h2>

    <form action="{{ route('admin.complaints.update', $complaint->id) }}" method="POST">
        @csrf
        @method('PUT')

        <!-- Ticket Number -->
        <div class="mb-4">
            <label class="block font-semibold">Ticket No:</label>
            <input
                type="text"
                value="{{ $complaint->ticket_no }}"
                class="border p-2 w-full bg-gray-100"
                readonly
            >
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label class="block font-semibold">Status:</label>

            <select name="status" class="border p-2 w-full">

                <option value="pending"
                    {{ $complaint->status == 'pending' ? 'selected' : '' }}>
                    Pending
                </option>

                <option value="assigned"
                    {{ $complaint->status == 'assigned' ? 'selected' : '' }}>
                    Assigned
                </option>

                <option value="in_progress"
                    {{ $complaint->status == 'in_progress' ? 'selected' : '' }}>
                    In Progress
                </option>

                <option value="resolved"
                    {{ $complaint->status == 'resolved' ? 'selected' : '' }}>
                    Resolved
                </option>

                <option value="closed"
                    {{ $complaint->status == 'closed' ? 'selected' : '' }}>
                    Closed
                </option>

            </select>
        </div>

        <!-- Assign Engineer -->
        <div class="mb-4">
            <label class="block font-semibold">Assign Engineer:</label>

            <select name="assigned_to" class="border p-2 w-full">
                <option value="">-- Select Engineer --</option>

                @foreach ($engineers as $engineer)
                    <option value="{{ $engineer->id }}"
                        {{ $complaint->assigned_to == $engineer->id ? 'selected' : '' }}>
                        {{ $engineer->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-3">
    <label class="form-label">Assign Technician</label>

    <select name="technician_id" class="form-control">
        <option value="">Select Technician</option>

        @foreach($technicians as $technician)
            <option value="{{ $technician->id }}"
                {{ $complaint->technician_id == $technician->id ? 'selected' : '' }}>
                {{ $technician->name }}
            </option>
        @endforeach
    </select>
</div>

        <!-- Remarks -->
<div class="mb-4">
    <label class="block font-semibold">Remarks:</label>

    <textarea
        name="remarks"
        rows="4"
        class="border p-2 w-full"
        placeholder="Enter remarks...">{{ old('remarks', $complaint->remarks) }}</textarea>
</div>

        <!-- Submit Button -->
        <button
            type="submit"
            class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded">
            Update Complaint
        </button>

    </form>
</div>

@endsection