@extends('layouts.admin')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Tambah Anggota</h1>
    <p class="text-gray-500">Input data anggota Pramuka E-Gudep</p>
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

<form action="{{ route('admin.members.store') }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow p-6 space-y-8">
    @csrf

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Data Akun</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input name="name" class="border rounded-lg px-4 py-3 w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input name="email" type="email" class="border rounded-lg px-4 py-3 w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                <input name="password" type="password" class="border rounded-lg px-4 py-3 w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                <input name="no_telp" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Keaktifan</label>
                <select name="status_keaktifan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="aktif">Aktif</option>
                    <option value="nonaktif">Nonaktif</option>
                    <option value="alumni">Alumni</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                <input name="foto" type="file" class="border rounded-lg px-4 py-3 w-full">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Data Kepramukaan</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NTA</label>
                <input name="nta" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NIS</label>
                <input name="nis" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Golongan</label>
                <select name="golongan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="penggalang">Penggalang</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tingkatan TKU</label>
                <select name="tingkatan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="">Pilih Tingkatan</option>
                    <option value="belum_tku">Belum TKU</option>
                    <option value="penggalang_ramu">Penggalang Ramu</option>
                    <option value="penggalang_rakit">Penggalang Rakit</option>
                    <option value="penggalang_terap">Penggalang Terap</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Regu</label>
                <input name="regu" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                <input name="kelas" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Angkatan</label>
                <input name="angkatan" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Masuk Gudep</label>
                <input name="tanggal_masuk" type="date" class="border rounded-lg px-4 py-3 w-full">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-2">Data Jabatan</h2>
        <p class="text-sm text-gray-500 mb-4">Isi masa bakti hanya jika anggota memiliki jabatan.</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan Regu</label>
                <select name="jabatan_regu" class="border rounded-lg px-4 py-3 w-full">
                    <option value="anggota">Anggota</option>
                    <option value="pinru">Pinru</option>
                    <option value="wapinru">Wapinru</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan Dewan Penggalang</label>
                <select name="jabatan_dewan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="">Tidak Menjabat</option>
                    <option value="pratama">Pratama</option>
                    <option value="wakil_ketua">Wakil Ketua</option>
                    <option value="kerani">Kerani</option>
                    <option value="juru_uang">Juru Uang</option>
                    <option value="anggota_dewan">Anggota Dewan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Penguji</label>
                <select name="is_penguji" class="border rounded-lg px-4 py-3 w-full">
                    <option value="0">Bukan Penguji</option>
                    <option value="1">Penguji</option>
                </select>
            </div>

            <div></div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Masa Bakti Mulai</label>
                <input name="masa_bakti_mulai" type="date" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Masa Bakti Selesai</label>
                <input name="masa_bakti_selesai" type="date" class="border rounded-lg px-4 py-3 w-full">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Data Identitas</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                <input name="tempat_lahir" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                <input name="tanggal_lahir" type="date" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="border rounded-lg px-4 py-3 w-full">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="laki_laki">Laki-laki</option>
                    <option value="perempuan">Perempuan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Wali</label>
                <input name="nama_wali" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telp Wali</label>
                <input name="no_telp_wali" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                <textarea name="alamat" class="border rounded-lg px-4 py-3 w-full"></textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.members.index') }}" class="px-5 py-3 rounded-lg border">
            Batal
        </a>

        <button class="bg-[#2E7D32] text-white px-6 py-3 rounded-lg hover:bg-[#1B5E20]">
            Simpan Anggota
        </button>
    </div>
</form>

@endsection