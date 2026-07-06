<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Dashboard</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <aside class="w-64 min-h-screen bg-white shadow-xl p-6 border-r">

        <h1 class="text-2xl font-bold text-blue-600 mb-8">
            Clinic Panel
        </h1>

        <nav class="space-y-2 text-sm">

            <a href="/dashboard"
               class="block px-4 py-2 rounded-lg hover:bg-gray-100">
                Dashboard
            </a>

            @if(auth()->user()->role === 'admin')

                <a href="/admin/dashboard"
                   class="block px-4 py-2 rounded-lg hover:bg-gray-100">
                    Admin Dashboard
                </a>

                <a href="/admin/doctors"
                   class="block px-4 py-2 rounded-lg hover:bg-gray-100">
                    Manage Doctors
                </a>

            @elseif(auth()->user()->role === 'doctor')

                <a href="/doctor/dashboard"
                   class="block px-4 py-2 rounded-lg hover:bg-gray-100">
                    Doctor Dashboard
                </a>

            @endif

        </nav>

    </aside>

    <!-- CONTENT -->
    <main class="flex-1 p-6">
        {{ $slot }}
    </main>

</div>

</body>
</html>