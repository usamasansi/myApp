<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin Panel</title>

    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="bg-gray-100">

    <div class="flex min-h-screen">

        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-5">
            <h2 class="text-2xl font-bold mb-6">Admin</h2>

            <nav class="space-y-2">
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Dashboard</a>

                @can('user.view')
                    <a href="{{ route('users.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Users</a>
                @endcan

                <a href="{{ route('payment.index') }}" class="block px-3 py-2 rounded hover:bg-gray-700">Payments</a>

            </nav>
        </aside>

        <!-- Content -->
        <main class="flex-1 p-6">

            <!-- Top Bar -->
            <div class="flex justify-between mb-6">
                <h1 class="text-2xl font-bold">@yield('title')</h1>
                <a href="{{ route('profile.edit') }}" class="text-blue-600">Profile</a>
            </div>

            <!-- Flash Message -->
            @if (session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')

        </main>
    </div>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    @stack('scripts')
</body>

</html>
