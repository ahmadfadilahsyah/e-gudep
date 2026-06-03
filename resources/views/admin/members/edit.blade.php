@extends('layouts.admin')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Edit Anggota</h1>
    <p class="text-gray-500">Perbarui data anggota Pramuka E-Gudep</p>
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

<form action="{{ route('admin.members.update', $member) }}" method="POST" enctype="multipart/form-data"
      class="bg-white rounded-2xl shadow p-6 space-y-8">
    @csrf
    @method('PUT')

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Data Akun</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label>
                <input name="name" value="{{ old('name', $member->name) }}" class="border rounded-lg px-4 py-3 w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                <input name="email" type="email" value="{{ old('email', $member->email) }}" class="border rounded-lg px-4 py-3 w-full" required>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telepon</label>
                <input name="no_telp" value="{{ old('no_telp', $member->no_telp) }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Keaktifan</label>
                <select name="status_keaktifan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="aktif" {{ old('status_keaktifan', $member->status_keaktifan) == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status_keaktifan', $member->status_keaktifan) == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    <option value="alumni" {{ old('status_keaktifan', $member->status_keaktifan) == 'alumni' ? 'selected' : '' }}>Alumni</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Foto</label>
                <input name="foto" type="file" class="border rounded-lg px-4 py-3 w-full">

                @if($member->foto)
                    <img src="{{ asset('storage/' . $member->foto) }}" class="mt-3 w-20 h-20 rounded-full object-cover border">
                @endif
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Data Kepramukaan</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NTA</label>
                <input name="nta" value="{{ old('nta', $member->memberProfile->nta ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">NIS</label>
                <input name="nis" value="{{ old('nis', $member->memberProfile->nis ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Golongan</label>
                <select name="golongan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="penggalang" {{ old('golongan', $member->memberProfile->golongan ?? '') == 'penggalang' ? 'selected' : '' }}>Penggalang</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tingkatan TKU</label>
                <select name="tingkatan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="">Pilih Tingkatan</option>
                    <option value="belum_tku" {{ old('tingkatan', $member->memberProfile->tingkatan ?? '') == 'belum_tku' ? 'selected' : '' }}>Belum TKU</option>
                    <option value="penggalang_ramu" {{ old('tingkatan', $member->memberProfile->tingkatan ?? '') == 'penggalang_ramu' ? 'selected' : '' }}>Penggalang Ramu</option>
                    <option value="penggalang_rakit" {{ old('tingkatan', $member->memberProfile->tingkatan ?? '') == 'penggalang_rakit' ? 'selected' : '' }}>Penggalang Rakit</option>
                    <option value="penggalang_terap" {{ old('tingkatan', $member->memberProfile->tingkatan ?? '') == 'penggalang_terap' ? 'selected' : '' }}>Penggalang Terap</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Regu</label>
                <input name="regu" value="{{ old('regu', $member->memberProfile->regu ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Kelas</label>
                <input name="kelas" value="{{ old('kelas', $member->memberProfile->kelas ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Angkatan</label>
                <input name="angkatan" value="{{ old('angkatan', $member->memberProfile->angkatan ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Masuk Gudep</label>
                <input name="tanggal_masuk" type="date" value="{{ old('tanggal_masuk', $member->memberProfile->tanggal_masuk ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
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
                    <option value="anggota" {{ old('jabatan_regu', $member->memberProfile->jabatan_regu ?? '') == 'anggota' ? 'selected' : '' }}>Anggota</option>
                    <option value="pinru" {{ old('jabatan_regu', $member->memberProfile->jabatan_regu ?? '') == 'pinru' ? 'selected' : '' }}>Pinru</option>
                    <option value="wapinru" {{ old('jabatan_regu', $member->memberProfile->jabatan_regu ?? '') == 'wapinru' ? 'selected' : '' }}>Wapinru</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jabatan Dewan Penggalang</label>
                <select name="jabatan_dewan" class="border rounded-lg px-4 py-3 w-full">
                    <option value="" {{ old('jabatan_dewan', $member->memberProfile->jabatan_dewan ?? '') == '' ? 'selected' : '' }}>Tidak Menjabat</option>
                    <option value="pratama" {{ old('jabatan_dewan', $member->memberProfile->jabatan_dewan ?? '') == 'pratama' ? 'selected' : '' }}>Pratama</option>
                    <option value="wakil_ketua" {{ old('jabatan_dewan', $member->memberProfile->jabatan_dewan ?? '') == 'wakil_ketua' ? 'selected' : '' }}>Wakil Ketua</option>
                    <option value="kerani" {{ old('jabatan_dewan', $member->memberProfile->jabatan_dewan ?? '') == 'kerani' ? 'selected' : '' }}>Kerani</option>
                    <option value="juru_uang" {{ old('jabatan_dewan', $member->memberProfile->jabatan_dewan ?? '') == 'juru_uang' ? 'selected' : '' }}>Juru Uang</option>
                    <option value="anggota_dewan" {{ old('jabatan_dewan', $member->memberProfile->jabatan_dewan ?? '') == 'anggota_dewan' ? 'selected' : '' }}>Anggota Dewan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Status Penguji</label>
                <select name="is_penguji" class="border rounded-lg px-4 py-3 w-full">
                    <option value="0" {{ old('is_penguji', $member->memberProfile->is_penguji ?? 0) == 0 ? 'selected' : '' }}>Bukan Penguji</option>
                    <option value="1" {{ old('is_penguji', $member->memberProfile->is_penguji ?? 0) == 1 ? 'selected' : '' }}>Penguji</option>
                </select>
            </div>

            <div></div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Masa Bakti Mulai</label>
                <input name="masa_bakti_mulai" type="date" value="{{ old('masa_bakti_mulai', $member->memberProfile->masa_bakti_mulai ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Masa Bakti Selesai</label>
                <input name="masa_bakti_selesai" type="date" value="{{ old('masa_bakti_selesai', $member->memberProfile->masa_bakti_selesai ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>
        </div>
    </div>

    <div>
        <h2 class="text-lg font-semibold text-gray-700 mb-4">Data Identitas</h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tempat Lahir</label>
                <input name="tempat_lahir" value="{{ old('tempat_lahir', $member->memberProfile->tempat_lahir ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Lahir</label>
                <input name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $member->memberProfile->tanggal_lahir ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Jenis Kelamin</label>
                <select name="jenis_kelamin" class="border rounded-lg px-4 py-3 w-full">
                    <option value="">Pilih Jenis Kelamin</option>
                    <option value="laki_laki" {{ old('jenis_kelamin', $member->memberProfile->jenis_kelamin ?? '') == 'laki_laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="perempuan" {{ old('jenis_kelamin', $member->memberProfile->jenis_kelamin ?? '') == 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nama Wali</label>
                <input name="nama_wali" value="{{ old('nama_wali', $member->memberProfile->nama_wali ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">No. Telp Wali</label>
                <input name="no_telp_wali" value="{{ old('no_telp_wali', $member->memberProfile->no_telp_wali ?? '') }}" class="border rounded-lg px-4 py-3 w-full">
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Alamat Lengkap</label>
                <textarea name="alamat" class="border rounded-lg px-4 py-3 w-full">{{ old('alamat', $member->memberProfile->alamat ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="flex justify-end gap-3">
        <a href="{{ route('admin.members.index') }}" class="px-5 py-3 rounded-lg border">
            Batal
        </a>

        <button class="bg-[#2E7D32] text-white px-6 py-3 rounded-lg hover:bg-[#1B5E20]">
            Simpan Perubahan
        </button>
    </div>
</form>

@endsection