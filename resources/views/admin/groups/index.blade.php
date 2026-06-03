@extends('layouts.admin')

@section('page-title', 'Data Regu')

@section('content')

<div class="mb-6 flex justify-between items-center">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Data Regu</h1>
        <p class="text-gray-500">Manajemen regu Penggalang E-Gudep</p>
    </div>

    <a href="{{ route('admin.scout-groups.create') }}"
       class="bg-[#2E7D32] text-white px-5 py-3 rounded-lg hover:bg-[#1B5E20]">
        + Tambah Regu
    </a>
</div>

@if(session('success'))
    <div class="mb-4 bg-green-100 text-green-700 px-4 py-3 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-2xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-[#3E2723] text-white">
            <tr>
                <th class="px-4 py-3 text-left">Nama Regu</th>
                <th class="px-4 py-3 text-left">Jenis</th>
                <th class="px-4 py-3 text-left">Gudep</th>
                <th class="px-4 py-3 text-right">Aksi</th>
            </tr>
        </thead>

        <tbody>
        @forelse($groups as $group)
            <tr class="border-b hover:bg-gray-50">
                <td class="px-4 py-3 font-medium">
                    {{ $group->nama_regu }}
                </td>

                <td class="px-4 py-3">
                    {{ ucfirst($group->jenis ?? '-') }}
                </td>

                <td class="px-4 py-3">
                    {{ $group->gudep->nama_gudep ?? '-' }}
                </td>

                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <a href="{{ route('admin.scout-groups.edit', $group) }}"
                       class="text-amber-600 hover:underline">
                        Edit
                    </a>

                    <span class="mx-1">|</span>

                    <form action="{{ route('admin.scout-groups.destroy', $group) }}"
                          method="POST"
                          class="inline"
                          onsubmit="return confirm('Yakin ingin menghapus regu ini?')">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-600 hover:underline">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="px-4 py-6 text-center text-gray-500">
                    Belum ada data regu.
                </td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $groups->links() }}
</div>

@endsection