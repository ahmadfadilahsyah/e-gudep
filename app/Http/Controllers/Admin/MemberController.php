<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\MemberProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\ScoutGroup;
use App\Models\MemberPosition;

class MemberController extends Controller
{
    public function index()
    {
        $search = request('search');

        $members = User::with('memberProfile')
            ->when($search, function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('admin.members.index', compact('members'));
    }

    public function create()
    {
        $groups = ScoutGroup::all();
        $positions = MemberPosition::all();

        return view('admin.members.create', compact('groups', 'positions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'no_telp' => 'nullable|string|max:20',
            'nta' => 'nullable|string|unique:member_profiles,nta',
            'nis' => 'nullable|string|unique:member_profiles,nis',
        ]);

        $fotoPath = null;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-anggota', 'public');
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'no_telp' => $request->no_telp,
            'foto' => $fotoPath,
            'status_keaktifan' => $request->status_keaktifan ?? 'aktif',
        ]);

        $user->assignRole('anggota');
                if ($request->filled('position_id')) {
            $user->positions()->attach($request->position_id, [
                'aktif' => true,
            ]);
        }

        MemberProfile::create([
            'user_id' => $user->id,
            'nta' => $request->nta,
            'nis' => $request->nis,
            'golongan' => $request->golongan ?? 'penggalang',
            'tempat_lahir' => $request->tempat_lahir,
            'tanggal_lahir' => $request->tanggal_lahir,
            'jenis_kelamin' => $request->jenis_kelamin,
            'alamat' => $request->alamat,
            'kelas' => $request->kelas,
            'regu' => $request->regu,
            'angkatan' => $request->angkatan,
            'tanggal_masuk' => $request->tanggal_masuk,
            'tingkatan' => $request->tingkatan,
            'jabatan_regu' => $request->jabatan_regu,
            'jabatan_dewan' => $request->jabatan_dewan,
            'is_penguji' => $request->is_penguji ?? false,
            'masa_bakti_mulai' => $request->masa_bakti_mulai,
            'masa_bakti_selesai' => $request->masa_bakti_selesai,
            'nama_wali' => $request->nama_wali,
            'no_telp_wali' => $request->no_telp_wali,
        ]);

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil ditambahkan.');
    }

    public function show(User $member)
    {
        $member->load('memberProfile');

        return view('admin.members.show', compact('member'));
    }

    public function edit(User $member)
    {
        $member->load('memberProfile');

        $groups = ScoutGroup::all();
        $positions = MemberPosition::all();

        return view(
            'admin.members.edit',
            compact(
                'member',
                'groups',
                'positions'
            )
        );
    }

    public function update(Request $request, User $member)
    {
        $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|unique:users,email,' . $member->id,
        ]);

        $fotoPath = $member->foto;

        if ($request->hasFile('foto')) {
            $fotoPath = $request->file('foto')->store('foto-anggota', 'public');
        }

        $member->update([
            'name' => $request->name,
            'email' => $request->email,
            'no_telp' => $request->no_telp,
            'foto' => $fotoPath,
            'status_keaktifan' => $request->status_keaktifan,
        ]);

        $member->memberProfile()->updateOrCreate(
            ['user_id' => $member->id],
            [
                'nta' => $request->nta,
                'nis' => $request->nis,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat' => $request->alamat,
                'kelas' => $request->kelas,
                'regu' => $request->regu,
                'angkatan' => $request->angkatan,
                'tanggal_masuk' => $request->tanggal_masuk,
                'tingkatan' => $request->tingkatan,
                'jabatan' => $request->jabatan,
                'masa_bakti_mulai' => $request->masa_bakti_mulai,
                'masa_bakti_selesai' => $request->masa_bakti_selesai,
                'nama_wali' => $request->nama_wali,
                'no_telp_wali' => $request->no_telp_wali,
            ]
        );

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(User $member)
    {
        $member->delete();

        return redirect()
            ->route('admin.members.index')
            ->with('success', 'Data anggota berhasil dihapus.');
    }
}