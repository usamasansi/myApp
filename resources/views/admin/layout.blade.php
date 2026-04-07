<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | Admin Panel</title>

    <!-- Tailwind CSS CDN for quick setup -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Optional: Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="bg-gray-100 text-gray-800">

    <!-- Header / Navbar -->
    <header class="bg-white shadow-md p-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">Admin Panel</h1>
        <nav>
            <a href="{{ route('dashboard') }}" class="mr-4 text-blue-600 hover:underline">Dashboard</a>
            @if(auth()->user()->hasRole('admin'))
                <a href="{{ route('users.index') }}" class="mr-4 text-blue-600 hover:underline">Users</a>
            @endif
            <a href="{{ route('profile.edit') }}" class="text-blue-600 hover:underline">Profile</a>
        </nav>
    </header>

    <!-- Main Content -->
    <main class="container mx-auto mt-6 p-4">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="text-center text-gray-500 mt-10 mb-4">
        &copy; {{ date('Y') }} My App
    </footer>
</body>
</html>
