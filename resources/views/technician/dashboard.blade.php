<x-app-layout>

    <div class="p-6">
    <h1 class="text-3xl font-bold">
        Technician Dashboard
    </h1>

    <p class="mt-4">
        Welcome Technician
    </p>

    <div class="mt-6">
        <h2 class="text-xl font-semibold mb-4">
            My Assigned Complaints
        </h2>

        @if($complaints->count() > 0)

            <div class="overflow-x-auto">
                <table class="w-full border border-gray-300">
                    <thead>
                        <tr class="bg-gray-100">
                            <th class="border px-4 py-2 text-left">Ticket No</th>
                            <th class="border px-4 py-2 text-left">Issue Type</th>
                            <th class="border px-4 py-2 text-left">Priority</th>
                            <th class="border px-4 py-2 text-left">Status</th>
                            <th class="border px-4 py-2 text-left">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach($complaints as $complaint)
                            <tr>
                                <td class="border px-4 py-2">
                                    {{ $complaint->ticket_no }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $complaint->issue_type }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $complaint->priority }}
                                </td>

                                <td class="border px-4 py-2">
                                    {{ $complaint->status }}
                                </td>

                                <td class="border px-4 py-2">
                                    <a href="{{ route('technician.complaints.show', $complaint->id) }}"
   class="inline-block px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
    View
</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        @else

            <p class="text-gray-600">
                No complaints assigned to you.
            </p>

        @endif
    </div>
</div>
</x-app-layout>