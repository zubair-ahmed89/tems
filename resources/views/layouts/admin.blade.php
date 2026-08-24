<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>TEMS Admin Panel</title>

    <script src="https://cdn.tailwindcss.com"></script>
</head>


<body class="bg-gray-100 text-gray-800">

<div class="min-h-screen flex">


    {{-- ================= SIDEBAR ================= --}}
    <aside class="w-64 bg-slate-900 text-white flex-shrink-0">

        {{-- Logo / Brand --}}
        <div class="h-20 flex items-center px-6 border-b border-slate-700">

            <div>
                <h1 class="text-xl font-bold tracking-wide">
                    TEMS
                </h1>

                <p class="text-xs text-slate-400 mt-1">
                    Admin Panel
                </p>
            </div>

        </div>


        {{-- Navigation --}}
        <nav class="p-4">

            <p class="text-xs font-semibold text-slate-500 uppercase
                      tracking-wider px-3 mb-3">
                Main Menu
            </p>


            <ul class="space-y-1">


                {{-- Dashboard --}}
                <li>

                    <a href="/admin/dashboard"
                       class="flex items-center gap-3 px-3 py-3 rounded-lg
                              bg-blue-600 text-white
                              hover:bg-blue-700 transition">

                        <span class="w-5 text-center">
                            ⌂
                        </span>

                        <span class="text-sm font-medium">
                            Dashboard
                        </span>

                    </a>

                </li>


                {{-- Users --}}
                <li>

                    <a href="/admin/users"
                       class="flex items-center gap-3 px-3 py-3 rounded-lg
                              text-slate-300
                              hover:bg-slate-800 hover:text-white
                              transition">

                        <span class="w-5 text-center">
                            U
                        </span>

                        <span class="text-sm font-medium">
                            Users
                        </span>

                    </a>

                </li>


                {{-- Exchanges --}}
                <li>

                    <a href="/admin/exchanges"
                       class="flex items-center gap-3 px-3 py-3 rounded-lg
                              text-slate-300
                              hover:bg-slate-800 hover:text-white
                              transition">

                        <span class="w-5 text-center">
                            E
                        </span>

                        <span class="text-sm font-medium">
                            Exchanges
                        </span>

                    </a>

                </li>


                {{-- Complaints --}}
                <li>

                    <a href="/admin/complaints"
                       class="flex items-center gap-3 px-3 py-3 rounded-lg
                              text-slate-300
                              hover:bg-slate-800 hover:text-white
                              transition">

                        <span class="w-5 text-center">
                            C
                        </span>

                        <span class="text-sm font-medium">
                            Complaints
                        </span>

                    </a>

                </li>


                {{-- Reports --}}
                <li>

                    <a href="/admin/reports"
                       class="flex items-center gap-3 px-3 py-3 rounded-lg
                              text-slate-300
                              hover:bg-slate-800 hover:text-white
                              transition">

                        <span class="w-5 text-center">
                            R
                        </span>

                        <span class="text-sm font-medium">
                            Reports
                        </span>

                    </a>

                </li>

            </ul>

        </nav>


        {{-- Sidebar Bottom --}}
        <div class="absolute bottom-0 w-64 p-4">

            <div class="border-t border-slate-700 pt-4">

                <p class="text-xs text-slate-500">
                    Telephone Exchange
                </p>

                <p class="text-xs text-slate-500 mt-1">
                    Management System
                </p>

            </div>

        </div>

    </aside>


    {{-- ================= MAIN AREA ================= --}}
    <div class="flex-1 min-w-0">


        {{-- Top Navigation --}}
        <header class="h-20 bg-white border-b border-gray-200
                       flex items-center justify-between px-6">

            <div>

                <h2 class="text-lg font-semibold text-gray-800">
                    Administration
                </h2>

                <p class="text-xs text-gray-500">
                    Manage your TEMS system
                </p>

            </div>


            {{-- Admin / Logout --}}
            <div class="flex items-center gap-4">


                {{-- Admin User --}}
                <div class="hidden sm:block text-right">

                    <p class="text-sm font-semibold text-gray-700">
                        Administrator
                    </p>

                    <p class="text-xs text-gray-400">
                        System Admin
                    </p>

                </div>


                {{-- Avatar --}}
                <div class="w-10 h-10 rounded-full bg-blue-100
                            text-blue-700 flex items-center justify-center
                            font-bold">

                    A

                </div>


                {{-- Logout --}}
                <form method="POST" action="/logout">

                    @csrf

                    <button
                        class="px-4 py-2 bg-red-500 text-white
                               text-sm font-medium rounded-lg
                               hover:bg-red-600 transition">

                        Logout

                    </button>

                </form>

            </div>

        </header>


        {{-- Main Content --}}
        <main class="p-6 lg:p-8">

            @yield('content')

        </main>


    </div>

</div>

</body>
</html>