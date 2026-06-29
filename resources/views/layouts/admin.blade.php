<!DOCTYPE html>
<html>
<head>
    <title>TEMS Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- Sidebar -->
    <div class="w-64 h-screen bg-gray-800 text-white p-5">
        <h2 class="text-xl font-bold mb-5">TEMS Admin</h2>

        <ul>
            <li class="mb-3"><a href="/admin/dashboard">Dashboard</a></li>
            <li class="mb-3"><a href="/admin/users">Users</a></li>
            <li class="mb-3"><a href="/admin/exchanges">Exchanges</a></li>
            <li class="mb-3"><a href="/admin/complaints">Complaints</a></li>
            <li class="mb-3"><a href="/admin/reports">Reports</a></li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="flex-1 p-6">

        <!-- Top Bar -->
        <div class="flex justify-between mb-5">
            <h1 class="text-2xl font-bold">Admin Dashboard</h1>

            <form method="POST" action="/logout">
                @csrf
                <button class="bg-red-500 text-white px-4 py-2 rounded">
                    Logout
                </button>
            </form>
        </div>

        <!-- Page Content -->
        @yield('content')

    </div>

</div>

</body>
</html>