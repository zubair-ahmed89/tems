@extends('layouts.admin')

@section('content')

<div class="space-y-6">

```
{{-- Page Header --}}
<div>
    <h1 class="text-2xl font-bold text-gray-800">
        Admin Dashboard
    </h1>

    <p class="text-sm text-gray-500 mt-1">
        Welcome to Telephone Exchange Management System
    </p>
</div>


{{-- Statistics Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

    {{-- Users --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6
                hover:shadow-md transition">

        <div class="flex items-center justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Total Users
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                     {{ $users }}
                </h2>

                <p class="text-xs text-gray-400 mt-2">
                    Registered users
                </p>
            </div>

            <div class="w-12 h-12 bg-blue-100 text-blue-600
                        rounded-full flex items-center justify-center">

                <span class="text-xl font-bold">
                    U
                </span>

            </div>

        </div>
    </div>


    {{-- Complaints --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6
                hover:shadow-md transition">

        <div class="flex items-center justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Total Complaints
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                     {{ $complaints }}
                </h2>

                <p class="text-xs text-gray-400 mt-2">
                    All registered complaints
                </p>
            </div>

            <div class="w-12 h-12 bg-red-100 text-red-600
                        rounded-full flex items-center justify-center">

                <span class="text-xl font-bold">
                    C
                </span>

            </div>

        </div>
    </div>


    {{-- Exchanges --}}
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6
                hover:shadow-md transition">

        <div class="flex items-center justify-between">

            <div>
                <p class="text-sm font-medium text-gray-500">
                    Total Exchanges
                </p>

                <h2 class="text-3xl font-bold text-gray-800 mt-2">
                    {{ $exchanges }}
                </h2>

                <p class="text-xs text-gray-400 mt-2">
                    Active exchanges
                </p>
            </div>

            <div class="w-12 h-12 bg-green-100 text-green-600
                        rounded-full flex items-center justify-center">

                <span class="text-xl font-bold">
                    E
                </span>

            </div>

        </div>
    </div>

</div>


{{-- Dashboard Information --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-semibold text-gray-800">
            System Overview
        </h2>

        <p class="text-sm text-gray-500 mt-2">
            Manage users, exchanges and complaints from the
            TEMS administration panel.
        </p>

    </div>


    <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">

        <h2 class="text-lg font-semibold text-gray-800">
            Quick Actions
        </h2>

        <div class="flex flex-wrap gap-3 mt-4">

            <a href="{{ route('admin.complaints.index') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg
                      text-sm hover:bg-blue-700 transition">
                View Complaints
            </a>

        </div>

    </div>

</div>
```

</div>

@endsection
