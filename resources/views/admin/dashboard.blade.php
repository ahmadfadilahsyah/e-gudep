@extends('layouts.admin')

@section('content')

<div class="mb-6">
    <p class="text-gray-500">Ringkasan data utama E-Gudep</p>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-[#2E7D32]">
        <p class="text-gray-500 text-sm">Total User</p>
        <h3 class="text-4xl font-bold mt-2">{{ $totalUsers }}</h3>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-[#D4A017]">
        <p class="text-gray-500 text-sm">Total Anggota</p>
        <h3 class="text-4xl font-bold mt-2">{{ $totalMembers }}</h3>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-green-500">
        <p class="text-gray-500 text-sm">Anggota Aktif</p>
        <h3 class="text-4xl font-bold mt-2">{{ $activeMembers }}</h3>
    </div>

    <div class="bg-white rounded-2xl shadow p-6 border-l-4 border-gray-500">
        <p class="text-gray-500 text-sm">Alumni</p>
        <h3 class="text-4xl font-bold mt-2">{{ $alumni }}</h3>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
    <div class="bg-white rounded-2xl shadow p-6">
        <p class="text-gray-500 text-sm">Penggalang</p>
        <h3 class="text-3xl font-bold mt-2">{{ $totalPenggalang }}</h3>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
        <p class="text-gray-500 text-sm">Penggalang Ramu</p>
        <h3 class="text-3xl font-bold mt-2">{{ $totalRamu }}</h3>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
        <p class="text-gray-500 text-sm">Penggalang Rakit</p>
        <h3 class="text-3xl font-bold mt-2">{{ $totalRakit }}</h3>
    </div>

    <div class="bg-white rounded-2xl shadow p-6">
        <p class="text-gray-500 text-sm">Penggalang Terap</p>
        <h3 class="text-3xl font-bold mt-2">{{ $totalTerap }}</h3>
    </div>
</div>

<div class="bg-white rounded-2xl shadow p-6">
    <h2 class="text-lg font-semibold text-gray-700 mb-4">Distribusi Tingkatan</h2>

    <div class="space-y-4">
        <div>
            <div class="flex justify-between text-sm mb-1">
                <span>Penggalang</span>
                <span>{{ $totalPenggalang }}</span>
            </div>
            <div class="h-3 bg-gray-200 rounded-full">
                <div class="h-3 bg-[#2E7D32] rounded-full" style="width: {{ $totalMembers ? ($totalPenggalang / $totalMembers) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex justify-between text-sm mb-1">
                <span>Penggalang Ramu</span>
                <span>{{ $totalRamu }}</span>
            </div>
            <div class="h-3 bg-gray-200 rounded-full">
                <div class="h-3 bg-[#8D6E63] rounded-full" style="width: {{ $totalMembers ? ($totalRamu / $totalMembers) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex justify-between text-sm mb-1">
                <span>Penggalang Rakit</span>
                <span>{{ $totalRakit }}</span>
            </div>
            <div class="h-3 bg-gray-200 rounded-full">
                <div class="h-3 bg-[#D4A017] rounded-full" style="width: {{ $totalMembers ? ($totalRakit / $totalMembers) * 100 : 0 }}%"></div>
            </div>
        </div>

        <div>
            <div class="flex justify-between text-sm mb-1">
                <span>Penggalang Terap</span>
                <span>{{ $totalTerap }}</span>
            </div>
            <div class="h-3 bg-gray-200 rounded-full">
                <div class="h-3 bg-blue-600 rounded-full" style="width: {{ $totalMembers ? ($totalTerap / $totalMembers) * 100 : 0 }}%"></div>
            </div>
        </div>
    </div>
</div>

@endsection