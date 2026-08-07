<div class="p-6">

    <h1 class="text-3xl font-bold mb-6">
        Complaint Details
    </h1>

    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 text-green-700 rounded">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white shadow rounded-lg p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <strong>Ticket No:</strong>
                <p>{{ $complaint->ticket_no }}</p>
            </div>

            <div>
                <strong>Issue Type:</strong>
                <p>{{ $complaint->issue_type }}</p>
            </div>

            <div>
                <strong>Priority:</strong>
                <p>{{ $complaint->priority }}</p>
            </div>

            <div>
                <strong>Exchange:</strong>
                <p>{{ $complaint->exchange->name ?? 'N/A' }}</p>
            </div>

            <div>
                <strong>User:</strong>
                <p>{{ $complaint->user->name ?? 'N/A' }}</p>
            </div>

            <div>
                <strong>Status:</strong>
                <p>{{ $complaint->status }}</p>
            </div>

        </div>

        <div class="mt-6">
            <strong>Description:</strong>

            <p class="mt-2 p-4 bg-gray-100 rounded">
                {{ $complaint->description }}
            </p>
        </div>

        <div class="mt-6">
            <strong>Current Remarks:</strong>

            <p class="mt-2 p-4 bg-gray-100 rounded">
                {{ $complaint->remarks ?? 'No remarks yet.' }}
            </p>
        </div>

        @if($complaint->resolved_at)

            <div class="mt-6">
                <strong>Resolved At:</strong>
                <p>{{ $complaint->resolved_at }}</p>
            </div>

        @endif


        {{-- Update Status Form --}}

        @if($complaint->status !== 'resolved')

            <div class="mt-8 border-t pt-6">

                <h2 class="text-xl font-semibold mb-4">
                    Update Complaint
                </h2>

                <form action="{{ route('technician.complaints.update-status', $complaint->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="mb-4">

                        <label for="status" class="block font-medium mb-2">
                            Status
                        </label>

                        <select name="status"
                                id="status"
                                class="w-full border rounded px-3 py-2">

                            <option value="assigned"
                                {{ $complaint->status === 'assigned' ? 'selected' : '' }}>
                                Assigned
                            </option>

                            <option value="in_progress"
                                {{ $complaint->status === 'in_progress' ? 'selected' : '' }}>
                                In Progress
                            </option>

                            <option value="resolved"
                                {{ $complaint->status === 'resolved' ? 'selected' : '' }}>
                                Resolved
                            </option>

                        </select>

                    </div>


                    <div class="mb-4">

                        <label for="remarks" class="block font-medium mb-2">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  id="remarks"
                                  rows="4"
                                  class="w-full border rounded px-3 py-2"
                                  placeholder="Enter your remarks">{{ $complaint->remarks }}</textarea>

                    </div>


                    <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                        Update Complaint
                    </button>

                </form>

            </div>

        @else

            <div class="mt-8 p-4 bg-green-100 text-green-700 rounded">
                This complaint has been resolved.
            </div>

        @endif


        <div class="mt-6">

            <a href="{{ route('technician.dashboard') }}"
               class="px-4 py-2 bg-gray-500 text-white rounded">
                Back to Dashboard
            </a>

        </div>

    </div>

</div>