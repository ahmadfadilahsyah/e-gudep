<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Gudep Admin</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex min-h-screen">

    <aside class="w-64 bg-[#3E2723] text-white">
        <div class="p-6 border-b border-white/10">
            <h1 class="text-2xl font-bold">E-Gudep</h1>
            <p class="text-sm text-gray-300">Admin Panel</p>
        </div>

        <nav class="p-4 space-y-2">
            <a href="{{ route('admin.dashboard') }}"
               class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#5D4037]' : 'hover:bg-[#5D4037]' }}">
                Dashboard
            </a>

            <a href="{{ route('admin.members.index') }}"
               class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.members.*') ? 'bg-[#5D4037]' : 'hover:bg-[#5D4037]' }}">
                Anggota
            </a>

            <a href="{{ route('admin.scout-groups.index') }}"
               class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.scout-groups.*') ? 'bg-[#5D4037]' : 'hover:bg-[#5D4037]' }}">
               Regu
            </a>

            <a href="{{ route('admin.gudeps.index') }}"
               class="block px-4 py-3 rounded-lg {{ request()->routeIs('admin.gudeps.*') ? 'bg-[#5D4037]' : 'hover:bg-[#5D4037]' }}">
               Gudep
            </a>

            <a href="#" class="block px-4 py-3 rounded-lg hover:bg-[#5D4037]">
                Presensi
            </a>

            <a href="#" class="block px-4 py-3 rounded-lg hover:bg-[#5D4037]">
                SKU / SKK
            </a>

            <a href="#" class="block px-4 py-3 rounded-lg hover:bg-[#5D4037]">
                Keuangan
            </a>
        </nav>
    </aside>

    <main class="flex-1">

        <header class="bg-white shadow-sm px-8 py-4 flex justify-between items-center">
            <h2 class="text-xl font-semibold text-gray-700">
                @yield('page-title', 'Dashboard')
            </h2>

            <div class="text-sm text-gray-600">
                {{ auth()->user()->name }}
            </div>
        </header>

        <section class="p-8">
            @yield('content')
        </section>

    </main>

</div>

</body>
</html>