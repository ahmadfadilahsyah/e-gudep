@extends('layouts.admin')

@section('page-title', 'Tambah Regu')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tambah Regu</h1>
    <p class="text-gray-500">Tambahkan data regu Penggalang</p>
</div>

@if($errors->any())
    <div class="mb-4 bg-red-100 text-red-700 px-4 py-3 rounded-lg">
        <ul class="list-disc ml-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('admin.scout-groups.store') }}" method="POST"
      class="bg-white rounded-2xl shadow p-6 space-y-5">
    @csrf

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Nomor Gudep</label>
        <input value="{{ $gudep->nomor_gudep ?? '-' }}"
               class="border rounded-lg px-4 py-3 w-full bg-gray-100"
               disabled>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Regu</label>
        <input name="nama_regu" class="border rounded-lg px-4 py-3 w-full" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Regu</label>
        <select name="jenis" class="border rounded-lg px-4 py-3 w-full">
            <option value="">Pilih Jenis</option>
            <option value="putra">Putra</option>
            <option value="putri">Putri</option>
        </select>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.scout-groups.index') }}" class="px-5 py-3 rounded-lg border">
            Batal
        </a>

        <button class="bg-[#2E7D32] text-white px-6 py-3 rounded-lg hover:bg-[#1B5E20]">
            Simpan Regu
        </button>
    </div>
</form>

@endsection