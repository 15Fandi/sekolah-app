<!DOCTYPE html>

<html lang="id">

<head>

<meta charset="UTF-8">

<meta name="viewport"
      content="width=device-width, initial-scale=1.0">

<title>Dashboard</title>

@vite(['resources/css/app.css','resources/js/app.js'])

</head>

<body class="bg-gray-100">

<div class="flex min-h-screen">

{{-- Sidebar --}}
@include('layouts.doctor.sidebar')

<div class="flex-1 flex flex-col">

   {{-- Topbar --}}
    @include('layouts.doctor.topbar')

   {{-- Content --}}
    <main class="p-8">

        @yield('content')

    </main>

</div>

</div>

</body>

</html>
