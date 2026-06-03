@extends('layouts.admin')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        Detail Anggota
    </h1>

    <p class="text-gray-500">
        Informasi lengkap anggota Pramuka
    </p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Profil -->
    <div class="bg-white rounded-2xl shadow p-6">

        <div class="flex flex-col items-center">

            @if($member->foto)
                <img
                    src="{{ asset('storage/' . $member->foto) }}"
                    class="w-36 h-36 rounded-full object-cover border-4 border-green-200"
                >
            @else
                <div class="w-36 h-36 rounded-full bg-gray-200 flex items-center justify-center text-4xl">
                    👤
                </div>
            @endif

            <h2 class="mt-4 text-xl font-bold">
                {{ $member->name }}
            </h2>

            <p class="text-gray-500">
                {{ $member->email }}
            </p>

            <span class="mt-3 px-4 py-2 rounded-full bg-green-100 text-green-700 text-sm">
                {{ ucfirst($member->status_keaktifan) }}
            </span>

        </div>

    </div>

    <!-- Data Anggota -->
    <div class="lg:col-span-2 bg-white rounded-2xl shadow p-6">

        <h3 class="text-lg font-semibold mb-4">
            Data Kepramukaan
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            <div>
                <label class="text-sm text-gray-500">NTA</label>
                <p class="font-medium">{{ $member->memberProfile->nta ?? '-' }}</p>
            </div>

            <div>
                <label class="text-sm text-gray-500">NIS</label>
                <p class="font-medium">{{ $member->memberProfile->nis ?? '-' }}</p>
            </div>

            <div>
                <label class="text-sm text-gray-500">Tingkatan</label>
                <p class="font-medium">
                    {{ ucwords(str_replace('_',' ', $member->memberProfile->tingkatan ?? '-')) }}
                </p>
            </div>

            <div>
                <label class="text-sm text-gray-500">Regu</label>
                <p class="font-medium">{{ $member->memberProfile->regu ?? '-' }}</p>
            </div>

            <div>
                <label class="text-sm text-gray-500">Kelas</label>
                <p class="font-medium">{{ $member->memberProfile->kelas ?? '-' }}</p>
            </div>

            <div>
                <label class="text-sm text-gray-500">Angkatan</label>
                <p class="font-medium">{{ $member->memberProfile->angkatan ?? '-' }}</p>
            </div>

            <div>
                <label class="text-sm text-gray-500">Jabatan</label>
                <p class="font-medium">{{ $member->memberProfile->jabatan ?? '-' }}</p>
            </div>

            <div>
                <label class="text-sm text-gray-500">Tanggal Masuk</label>
                <p class="font-medium">{{ $member->memberProfile->tanggal_masuk ?? '-' }}</p>
            </div>

        </div>

    </div>

</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">

    <!-- Biodata -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h3 class="text-lg font-semibold mb-4">
            Biodata
        </h3>

        <div class="space-y-3">

            <p>
                <span class="text-gray-500">Tempat Lahir:</span>
                {{ $member->memberProfile->tempat_lahir ?? '-' }}
            </p>

            <p>
                <span class="text-gray-500">Tanggal Lahir:</span>
                {{ $member->memberProfile->tanggal_lahir ?? '-' }}
            </p>

            <p>
                <span class="text-gray-500">Jenis Kelamin:</span>
                {{ $member->memberProfile->jenis_kelamin ?? '-' }}
            </p>

            <p>
                <span class="text-gray-500">Alamat:</span>
                {{ $member->memberProfile->alamat ?? '-' }}
            </p>

        </div>

    </div>

    <!-- Data Wali -->
    <div class="bg-white rounded-2xl shadow p-6">

        <h3 class="text-lg font-semibold mb-4">
            Data Wali
        </h3>

        <div class="space-y-3">

            <p>
                <span class="text-gray-500">Nama Wali:</span>
                {{ $member->memberProfile->nama_wali ?? '-' }}
            </p>

            <p>
                <span class="text-gray-500">No. Telp Wali:</span>
                {{ $member->memberProfile->no_telp_wali ?? '-' }}
            </p>

        </div>

    </div>

</div>

<div class="mt-6 flex gap-3">

    <a href="{{ route('admin.members.edit', $member) }}"
       class="px-5 py-3 bg-yellow-500 text-white rounded-lg">
        Edit Data
    </a>

    <a href="{{ route('admin.members.index') }}"
       class="px-5 py-3 border rounded-lg">
        Kembali
    </a>

</div>

@endsection