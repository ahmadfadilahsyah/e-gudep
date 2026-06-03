@extends('layouts.admin')
@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Anggota</h1>
        <p class="text-gray-500">Manajemen data anggota E-Gudep</p>
    </div>

    <a href="{{ route('admin.members.create') }}"
       class="bg-[#2E7D32] text-white px-5 py-3 rounded-lg hover:bg-[#1B5E20]">
        + Tambah Anggota
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<form method="GET"
      action="{{ route('admin.members.index') }}"
      class="mb-4">

    <input
        type="text"
        name="search"
        value="{{ request('search') }}"
        placeholder="Cari anggota..."
        class="border rounded-lg px-4 py-3 w-full md:w-80"
    >

</form>

<div class="bg-white rounded-2xl shadow overflow-hidden">

    <table class="w-full text-sm">

        <thead class="bg-[#3E2723] text-white">
            <tr>
                <th class="px-4 py-3 text-left">Foto</th>
                <th class="px-4 py-3 text-left">Nama</th>
                <th class="px-4 py-3 text-left">Email</th>
                <th class="px-4 py-3 text-left">NTA</th>
                <th class="px-4 py-3 text-left">Tingkatan</th>
                <th class="px-4 py-3 text-left">Regu</th>
                <th class="px-4 py-3 text-left">Status</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>

        <tbody>

        @forelse($members as $member)

            <tr class="border-b hover:bg-gray-50">

                <td class="px-4 py-3">

                    @if($member->foto)

                        <img
                            src="{{ asset('storage/' . $member->foto) }}"
                            class="w-12 h-12 rounded-full object-cover border"
                        >

                    @else

                        <div class="w-12 h-12 rounded-full bg-gray-200 flex items-center justify-center text-gray-500">
                            ?
                        </div>

                    @endif

                </td>

                <td class="px-4 py-3 font-medium">
                    {{ $member->name }}
                </td>

                <td class="px-4 py-3">
                    {{ $member->email }}
                </td>

                <td class="px-4 py-3">
                    {{ $member->memberProfile->nta ?? '-' }}
                </td>

                <td class="px-4 py-3">

                    <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700">
                        {{ ucwords(str_replace('_', ' ', $member->memberProfile->tingkatan ?? '-')) }}
                    </span>

                </td>

                <td class="px-4 py-3">
                    {{ $member->memberProfile->regu ?? '-' }}
                </td>

                <td class="px-4 py-3">

                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                        {{ $member->status_keaktifan }}
                    </span>

                </td>

                <td class="px-4 py-3 text-right whitespace-nowrap">

                    <a href="{{ route('admin.members.show', $member) }}"
                       class="text-blue-600 hover:underline">
                        Detail
                    </a>

                    <span class="mx-1">|</span>

                    <a href="{{ route('admin.members.edit', $member) }}"
                       class="text-amber-600 hover:underline">
                        Edit
                    </a>

                    <span class="mx-1">|</span>

                    <form action="{{ route('admin.members.destroy', $member) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="text-red-600 hover:underline">
                            Hapus
                        </button>

                    </form>

                </td>

            </tr>

        @empty

            <tr>
                <td colspan="8"
                    class="px-4 py-6 text-center text-gray-500">
                    Belum ada data anggota.
                </td>
            </tr>

        @endforelse

        </tbody>

    </table>

</div>

<div class="mt-6">
    {{ $members->links() }}
</div>

@endsection