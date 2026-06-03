<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gudep;
use Illuminate\Http\Request;

class GudepController extends Controller
{
    public function index()
    {
        $gudeps = Gudep::latest()->paginate(10);

        return view('admin.gudeps.index', compact('gudeps'));
    }

    public function create()
    {
        return view('admin.gudeps.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_gudep' => 'required',
            'nama_gudep' => 'required',
        ]);

        Gudep::create($request->all());

        return redirect()
            ->route('admin.gudeps.index')
            ->with('success', 'Gudep berhasil ditambahkan');
    }

    public function edit(Gudep $gudep)
    {
        return view('admin.gudeps.edit', compact('gudep'));
    }

    public function update(Request $request, Gudep $gudep)
    {
        $request->validate([
            'nomor_gudep' => 'required',
            'nama_gudep' => 'required',
        ]);

        $gudep->update($request->all());

        return redirect()
            ->route('admin.gudeps.index')
            ->with('success', 'Gudep berhasil diperbarui');
    }

    public function destroy(Gudep $gudep)
    {
        $gudep->delete();

        return redirect()
            ->route('admin.gudeps.index')
            ->with('success', 'Gudep berhasil dihapus');
    }
}