<x-app-layout>

<div class="card shadow-sm p-4">

    <h4 class="mb-4">
        Complaint Detail
    </h4>


    <div class="row">

        <div class="col-md-6 mb-3">
            <strong>Ticket No:</strong>
            <br>
            {{ $complaint->ticket_no }}
        </div>


        <div class="col-md-6 mb-3">
            <strong>User:</strong>
            <br>
            {{ $complaint->user->name }}
        </div>


        <div class="col-md-6 mb-3">
            <strong>Exchange:</strong>
            <br>
            {{ $complaint->exchange->name }}
        </div>


        <div class="col-md-6 mb-3">
            <strong>Issue Type:</strong>
            <br>
            {{ $complaint->issue_type }}
        </div>


        <div class="col-md-12 mb-3">
            <strong>Description:</strong>
            <br>
            {{ $complaint->description }}
        </div>


        <div class="col-md-6 mb-3">
            <strong>Priority:</strong>
            <br>

            <span class="badge bg-warning">
                {{ ucfirst($complaint->priority) }}
            </span>

        </div>


        <div class="col-md-6 mb-3">
            <strong>Status:</strong>
            <br>

            <span class="badge bg-info">
                {{ ucfirst(str_replace('_',' ', $complaint->status)) }}
            </span>

        </div>


        <div class="col-md-12 mb-3">
            <strong>Remarks:</strong>
            <br>
            {{ $complaint->remarks ?? 'No remarks yet' }}
        </div>


    </div>

</div>

    <form action="{{ route('engineer.complaints.updateStatus', $complaint->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
    <label class="form-label">
        Assign Technician
    </label>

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

        <div class="mb-3">

            <label class="form-label">
                Status
            </label>

            <select name="status" class="form-control">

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

            </select>

        </div>


        <div class="mb-3">

            <label class="form-label">
                Remarks
            </label>

            <textarea 
                name="remarks" 
                class="form-control"
                rows="3">{{ $complaint->remarks }}</textarea>

        </div>


        <button type="submit" class="btn btn-primary">
            Update Status
        </button>


    </form>

</div>


</div>

</x-app-layout>