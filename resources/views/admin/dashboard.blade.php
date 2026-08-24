@extends('layouts.admin')

@section('content')

<div class="space-y-8">

    {{-- Page Header --}}
    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Admin Dashboard
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            Welcome to Telephone Exchange Management System
        </p>
    </div>

{{-- Statistics Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    {{-- Total Users --}}
    <div class="bg-white rounded-2xl border border-gray-100
                shadow-sm hover:shadow-lg transition duration-200
                p-6">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Total Users
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-3">
                    {{ $users }}
                </h2>

                <p class="text-xs text-gray-400 mt-2">
                    Registered users
                </p>
            </div>

            {{-- Icon --}}
            <div class="w-12 h-12 rounded-xl bg-blue-100
                        text-blue-600 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M17 20h5v-2a4 4 0 00-4-4h-1M9 20H4v-2a4 4 0 014-4h1m8-5a4 4 0 11-8 0 4 4 0 018 0z"/>

                </svg>

            </div>

        </div>

    </div>


    {{-- Total Complaints --}}
    <div class="bg-white rounded-2xl border border-gray-100
                shadow-sm hover:shadow-lg transition duration-200
                p-6">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Total Complaints
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-3">
                    {{ $complaints }}
                </h2>

                <p class="text-xs text-gray-400 mt-2">
                    All registered complaints
                </p>
            </div>

            {{-- Icon --}}
            <div class="w-12 h-12 rounded-xl bg-red-100
                        text-red-600 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M12 9v2m0 4h.01M10.29 3.86l-7.4 13A2 2 0 004.62 20h14.76a2 2 0 001.73-3l-7.4-13a2 2 0 00-3.42 0z"/>

                </svg>

            </div>

        </div>

    </div>


    {{-- Total Exchanges --}}
    <div class="bg-white rounded-2xl border border-gray-100
                shadow-sm hover:shadow-lg transition duration-200
                p-6">

        <div class="flex items-start justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Total Exchanges
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-3">
                    {{ $exchanges }}
                </h2>

                <p class="text-xs text-gray-400 mt-2">
                    Active exchanges
                </p>
            </div>

            {{-- Icon --}}
            <div class="w-12 h-12 rounded-xl bg-green-100
                        text-green-600 flex items-center justify-center">

                <svg xmlns="http://www.w3.org/2000/svg"
                     class="w-6 h-6"
                     fill="none"
                     viewBox="0 0 24 24"
                     stroke="currentColor">

                    <path stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M3 7h18M5 7v10a2 2 0 002 2h10a2 2 0 002-2V7M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2"/>

                </svg>

            </div>

        </div>

    </div>

</div>


    {{-- System Overview + Quick Actions --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        {{-- System Overview --}}
        <div class="bg-white rounded-2xl border border-gray-100
                    shadow-sm p-6">

            <div class="flex items-center gap-3">

                <div class="w-10 h-10 bg-blue-100 text-blue-600
                            rounded-lg flex items-center justify-center">

                    <span class="font-bold">
                        i
                    </span>

                </div>

                <h2 class="text-lg font-semibold text-gray-800">
                    System Overview
                </h2>

            </div>

            <p class="text-sm text-gray-500 mt-4 leading-6">
                Manage users, exchanges and complaints from the
                TEMS administration panel.
            </p>

        </div>


        {{-- Quick Actions --}}
        <div class="bg-white rounded-2xl border border-gray-100
                    shadow-sm p-6">

            <h2 class="text-lg font-semibold text-gray-800">
                Quick Actions
            </h2>

            <p class="text-sm text-gray-500 mt-1">
                Quickly access important sections.
            </p>

            <div class="mt-5">

                <a href="{{ route('admin.complaints.index') }}"
                   class="inline-flex items-center px-5 py-2.5
                          bg-blue-600 text-white text-sm font-medium
                          rounded-lg hover:bg-blue-700
                          focus:ring-4 focus:ring-blue-100
                          transition duration-200">

                    View Complaints

                </a>

            </div>

        </div>

    </div>


    {{-- Recent Complaints --}}
    <div class="bg-white rounded-2xl border border-gray-100
                shadow-sm overflow-hidden">

        {{-- Section Header --}}
        <div class="p-6 border-b border-gray-100
                    flex flex-col sm:flex-row
                    sm:items-center sm:justify-between gap-3">

            <div>

                <h2 class="text-lg font-semibold text-gray-800">
                    Recent Complaints
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    Latest complaints submitted in the system
                </p>

            </div>

            <a href="{{ route('admin.complaints.index') }}"
               class="text-sm text-blue-600 hover:text-blue-700
                      font-medium">

                View All →

            </a>

        </div>


        {{-- Complaints Table --}}
        <div class="overflow-x-auto">

            <table class="w-full text-sm">

                <thead class="bg-gray-50">

                    <tr class="text-left text-gray-500">

                        <th class="px-6 py-4 font-semibold">
                            Ticket
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            User
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Exchange
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Priority
                        </th>

                        <th class="px-6 py-4 font-semibold">
                            Status
                        </th>

                        <th class="px-6 py-4 font-semibold text-right">
                            Action
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-gray-100">

                    @forelse($recentComplaints as $complaint)

                        <tr class="hover:bg-gray-50 transition duration-150">

                            {{-- Ticket --}}
                            <td class="px-6 py-4">

                                <span class="font-semibold text-gray-800">
                                    {{ $complaint->ticket_no }}
                                </span>

                            </td>


                            {{-- User --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $complaint->user->name ?? 'N/A' }}
                            </td>


                            {{-- Exchange --}}
                            <td class="px-6 py-4 text-gray-600">
                                {{ $complaint->exchange->name ?? 'N/A' }}
                            </td>


                            {{-- Priority --}}
                            <td class="px-6 py-4">

                                <span class="inline-flex items-center
                                    px-2.5 py-1 rounded-full
                                    text-xs font-semibold

                                    @if($complaint->priority === 'high')
                                        bg-red-100 text-red-700
                                    @elseif($complaint->priority === 'medium')
                                        bg-yellow-100 text-yellow-700
                                    @else
                                        bg-green-100 text-green-700
                                    @endif">

                                    {{ ucfirst($complaint->priority) }}

                                </span>

                            </td>


                            {{-- Status --}}
                            <td class="px-6 py-4">

                                <span class="inline-flex items-center
                                    px-2.5 py-1 rounded-full
                                    text-xs font-semibold

                                    @if($complaint->status === 'pending')
                                        bg-yellow-100 text-yellow-700
                                    @elseif($complaint->status === 'assigned')
                                        bg-blue-100 text-blue-700
                                    @elseif($complaint->status === 'in_progress')
                                        bg-purple-100 text-purple-700
                                    @elseif($complaint->status === 'resolved')
                                        bg-green-100 text-green-700
                                    @else
                                        bg-gray-100 text-gray-700
                                    @endif">

                                    {{ ucfirst(str_replace('_', ' ', $complaint->status)) }}

                                </span>

                            </td>


                            {{-- Action --}}
                            <td class="px-6 py-4 text-right">

                                <a href="{{ route('admin.complaints.edit', $complaint->id) }}"
                                   class="inline-flex items-center
                                          px-3 py-1.5
                                          text-sm font-medium
                                          text-blue-600
                                          hover:text-blue-800
                                          hover:bg-blue-50
                                          rounded-lg transition">

                                    View

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="6"
                                class="px-6 py-10 text-center
                                       text-gray-500">

                                No complaints found.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection