<x-app-layout>
<div class="max-w-6xl mx-auto">

    {{-- Page Header --}}
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Complaint Details
        </h1>

        <p class="text-gray-500 mt-1">
            View and manage complaint information
        </p>
    </div>


    {{-- Success Message --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-100 border border-green-200
                    text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif


    {{-- Main Complaint Card --}}
    <div class="bg-white shadow-lg rounded-xl overflow-hidden">

        {{-- Card Header --}}
        <div class="bg-gray-50 border-b px-6 py-5
                    flex flex-col md:flex-row md:items-center
                    md:justify-between gap-4">

            <div>
                <p class="text-sm text-gray-500">
                    Ticket Number
                </p>

                <h2 class="text-xl font-bold text-gray-800">
                    {{ $complaint->ticket_no }}
                </h2>
            </div>


            {{-- Status Badge --}}
            <div>
                @if($complaint->status === 'resolved')

                    <span class="inline-flex items-center px-4 py-2
                                 rounded-full text-sm font-semibold
                                 bg-green-100 text-green-700">
                        ● Resolved
                    </span>

                @elseif($complaint->status === 'in_progress')

                    <span class="inline-flex items-center px-4 py-2
                                 rounded-full text-sm font-semibold
                                 bg-blue-100 text-blue-700">
                        ● In Progress
                    </span>

                @else

                    <span class="inline-flex items-center px-4 py-2
                                 rounded-full text-sm font-semibold
                                 bg-yellow-100 text-yellow-700">
                        ● Assigned
                    </span>

                @endif
            </div>

        </div>


        {{-- Complaint Information --}}
        <div class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">


                {{-- Issue Type --}}
                <div class="border rounded-lg p-4">
                    <p class="text-sm text-gray-500 mb-1">
                        Issue Type
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $complaint->issue_type }}
                    </p>
                </div>


                {{-- Priority --}}
                <div class="border rounded-lg p-4">

                    <p class="text-sm text-gray-500 mb-1">
                        Priority
                    </p>

                    @if($complaint->priority === 'high')

                        <span class="inline-block px-3 py-1
                                     rounded-full text-sm font-semibold
                                     bg-red-100 text-red-700">
                            High
                        </span>

                    @elseif($complaint->priority === 'medium')

                        <span class="inline-block px-3 py-1
                                     rounded-full text-sm font-semibold
                                     bg-yellow-100 text-yellow-700">
                            Medium
                        </span>

                    @else

                        <span class="inline-block px-3 py-1
                                     rounded-full text-sm font-semibold
                                     bg-green-100 text-green-700">
                            Low
                        </span>

                    @endif

                </div>


                {{-- Exchange --}}
                <div class="border rounded-lg p-4">

                    <p class="text-sm text-gray-500 mb-1">
                        Exchange
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $complaint->exchange->name ?? 'N/A' }}
                    </p>

                </div>


                {{-- User --}}
                <div class="border rounded-lg p-4">

                    <p class="text-sm text-gray-500 mb-1">
                        Reported By
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $complaint->user->name ?? 'N/A' }}
                    </p>

                </div>


                {{-- Status --}}
                <div class="border rounded-lg p-4">

                    <p class="text-sm text-gray-500 mb-1">
                        Current Status
                    </p>

                    <p class="font-semibold text-gray-800 capitalize">
                        {{ str_replace('_', ' ', $complaint->status) }}
                    </p>

                </div>


                {{-- Resolved Date --}}
                <div class="border rounded-lg p-4">

                    <p class="text-sm text-gray-500 mb-1">
                        Resolved At
                    </p>

                    <p class="font-semibold text-gray-800">
                        {{ $complaint->resolved_at ?? 'Not resolved yet' }}
                    </p>

                </div>

            </div>


            {{-- Description --}}
            <div class="mt-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    Complaint Description
                </h3>

                <div class="bg-gray-50 border rounded-lg p-5 text-gray-700">
                    {{ $complaint->description }}
                </div>

            </div>


            {{-- Current Remarks --}}
            <div class="mt-6">

                <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    Current Remarks
                </h3>

                <div class="bg-gray-50 border rounded-lg p-5 text-gray-700">

                    @if($complaint->remarks)
                        {{ $complaint->remarks }}
                    @else
                        <span class="text-gray-400">
                            No remarks added yet.
                        </span>
                    @endif

                </div>

            </div>


            {{-- Update Complaint --}}
            @if($complaint->status !== 'resolved')

                <div class="mt-8 border-t pt-8">

                    <h2 class="text-xl font-bold text-gray-800 mb-1">
                        Update Complaint
                    </h2>

                    <p class="text-gray-500 mb-6">
                        Update the complaint status and add your remarks.
                    </p>


                    <form
                        action="{{ route('technician.complaints.update-status', $complaint->id) }}"
                        method="POST"
                        class="space-y-5">

                        @csrf
                        @method('PUT')


                        {{-- Status --}}
                        <div>

                            <label for="status"
                                   class="block font-medium text-gray-700 mb-2">
                                Status
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="w-full border border-gray-300
                                       rounded-lg px-4 py-3
                                       focus:ring-2 focus:ring-blue-500
                                       focus:border-blue-500">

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


                        {{-- Remarks --}}
                        <div>

                            <label for="remarks"
                                   class="block font-medium text-gray-700 mb-2">
                                Remarks
                            </label>

                            <textarea
                                name="remarks"
                                id="remarks"
                                rows="5"
                                class="w-full border border-gray-300
                                       rounded-lg px-4 py-3
                                       focus:ring-2 focus:ring-blue-500
                                       focus:border-blue-500"
                                placeholder="Enter your remarks...">{{ $complaint->remarks }}</textarea>

                        </div>


                        {{-- Submit --}}
                        <div>

                            <button
                                type="submit"
                                class="px-6 py-3 bg-blue-600
                                       text-white font-medium
                                       rounded-lg
                                       hover:bg-blue-700
                                       transition">

                                Update Complaint

                            </button>

                        </div>

                    </form>

                </div>


            @else

                {{-- Resolved Message --}}
                <div class="mt-8 p-5 bg-green-50
                            border border-green-200 rounded-lg">

                    <div class="flex items-center gap-3">

                        <div class="text-green-600 text-xl">
                            ✓
                        </div>

                        <div>
                            <h3 class="font-semibold text-green-800">
                                Complaint Resolved
                            </h3>

                            <p class="text-sm text-green-700 mt-1">
                                This complaint has been successfully resolved.
                            </p>
                        </div>

                    </div>

                </div>

            @endif


            {{-- Back Button --}}
            <div class="mt-8 pt-6 border-t">

                <a
                    href="{{ route('technician.dashboard') }}"
                    class="inline-flex items-center px-5 py-2.5
                           bg-gray-600 text-white
                           rounded-lg
                           hover:bg-gray-700
                           transition">

                    ← Back to Dashboard

                </a>

            </div>

        </div>

    </div>

</div>
</x-app-layout>