<x-app-layout>

    <div class="container mt-4">

        <h2>My Assigned Complaints</h2>

        <table class="table table-bordered">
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

                @forelse($complaints as $complaint)

                    <tr>
                        <td>{{ $complaint->ticket_no }}</td>
                        <td>{{ $complaint->user->name }}</td>
                        <td>{{ $complaint->exchange->name }}</td>
                        <td>{{ $complaint->issue_type }}</td>
                        <td>{{ $complaint->priority }}</td>
                        <td>{{ $complaint->status }}</td>

                        <td>
                            <a href="{{ route('engineer.complaints.show', $complaint->id) }}"
   class="btn btn-primary btn-sm">
    View
</a>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="7">
                            No complaints assigned.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</x-app-layout>