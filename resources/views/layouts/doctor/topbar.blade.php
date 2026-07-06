<div class="bg-white shadow-sm border-b px-8 py-4 flex justify-between items-center">


<div>

    <h1 class="text-2xl font-bold text-gray-800">
        @if(auth()->user()->role == 'admin')
            Dashboard Admin
        @else
            Dashboard Dokter
        @endif
    </h1>

    <p class="text-gray-500 text-sm">
        Selamat datang, {{ auth()->user()->name }}
    </p>

</div>

<div class="flex items-center gap-5">

    <div class="text-right">
        <div class="font-semibold">
            {{ auth()->user()->name }}
        </div>

        <div class="text-sm text-gray-500 capitalize">
            {{ auth()->user()->role }}
        </div>
    </div>

    <div class="w-11 h-11 rounded-full bg-blue-600 text-white flex items-center justify-center font-bold text-lg">
        {{ strtoupper(substr(auth()->user()->name,0,1)) }}
    </div>

</div>


</div>
