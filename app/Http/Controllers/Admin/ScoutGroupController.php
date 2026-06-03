<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScoutGroup;
use App\Models\Gudep;
use Illuminate\Http\Request;

class ScoutGroupController extends Controller
{
    public function index()
    {
        $groups = ScoutGroup::with('gudep')
            ->latest()
            ->paginate(10);

        return view('admin.groups.index', compact('groups'));
    }

    public function create()
    {
        $gudep = Gudep::first();

        return view('admin.groups.create', compact('gudep'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_regu' => 'required|string|max:100',
            'jenis' => 'nullable|in:putra,putri',
        ]);

        $gudep = Gudep::first();

        if (!$gudep) {
            return back()->withErrors([
                'gudep' => 'Data Gudep belum tersedia. Buat data Gudep terlebih dahulu.',
            ]);
        }

        ScoutGroup::create([
            'gudep_id' => $gudep->id,
            'nama_regu' => $request->nama_regu,
            'jenis' => $request->jenis,
        ]);

        return redirect()
            ->route('admin.scout-groups.index')
            ->with('success', 'Regu berhasil ditambahkan.');
    }

    public function edit(ScoutGroup $group)
    {
        $gudep = Gudep::first();

        return view('admin.groups.edit', compact('group', 'gudep'));
    }

    public function update(Request $request, ScoutGroup $group)
    {
        $request->validate([
            'nama_regu' => 'required|string|max:100',
            'jenis' => 'nullable|in:putra,putri',
        ]);

        $group->update([
            'nama_regu' => $request->nama_regu,
            'jenis' => $request->jenis,
        ]);

        return redirect()
            ->route('admin.scout-groups.index')
            ->with('success', 'Regu berhasil diperbarui.');
    }

    public function destroy(ScoutGroup $group)
    {
        $group->delete();

        return redirect()
            ->route('admin.scout-groups.index')
            ->with('success', 'Regu berhasil dihapus.');
    }
}