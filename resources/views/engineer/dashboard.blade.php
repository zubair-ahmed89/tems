<div class="p-6">

    <h1 class="text-3xl font-bold">
        Engineer Dashboard
    </h1>

    <p class="mt-4 mb-6">
        Welcome Engineer
    </p>

    <h2 class="text-2xl font-semibold mb-4">
        Assigned Complaints
    </h2>

    @if($complaints->count() > 0)

        <div class="overflow-x-auto">

            <table class="w-full border-collapse border">

                <thead>
                    <tr class="bg-gray-100">

                        <th class="border p-3 text-left">
                            Ticket No
                        </th>

                        <th class="border p-3 text-left">
                            Issue Type
                        </th>

                        <th class="border p-3 text-left">
                            Priority
                        </th>

                        <th class="border p-3 text-left">
                            Status
                        </th>

                        <th class="border p-3 text-left">
                            Action
                        </th>

                    </tr>
                </thead>

                <tbody>

                    @foreach($complaints as $complaint)

                        <tr>

                            <td class="border p-3">
                                {{ $complaint->ticket_no }}
                            </td>

                            <td class="border p-3">
                                {{ $complaint->issue_type }}
                            </td>

                            <td class="border p-3">
                                {{ $complaint->priority }}
                            </td>

                            <td class="border p-3">
                                {{ $complaint->status }}
                            </td>

                            <td class="border p-3">

                                <a
                                    href="{{ route('engineer.complaints.show', $complaint->id) }}"
                                    class="bg-blue-500 text-white px-3 py-2 rounded"
                                >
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