<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::orderBy('merk')
            ->orderBy('nama')
            ->get();
            
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        return view('kendaraan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'merk'  => 'required|string|max:50',
            'jenis' => 'required|string|max:30',
            'nama'  => 'required|string|max:100',
            'nopol' => 'required|string|max:15|unique:m_kendaraan,nopol',
        ]);

        Kendaraan::create($validated);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil ditambahkan!');
    }

    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load(['titipan' => function($query) {
            $query->latest('tgl_titip');
        }]);
        
        return view('kendaraan.show', compact('kendaraan'));
    }

    public function edit(Kendaraan $kendaraan)
    {
        return view('kendaraan.edit', compact('kendaraan'));
    }

    public function update(Request $request, Kendaraan $kendaraan)
    {
        $validated = $request->validate([
            'merk'  => 'required|string|max:50',
            'jenis' => 'required|string|max:30',
            'nama'  => 'required|string|max:100',
            'nopol' => [
                'required',
                'string',
                'max:15',
                Rule::unique('m_kendaraan', 'nopol')
                    ->ignore($kendaraan->id_kendaraan, 'id_kendaraan')
            ],
        ]);

        $kendaraan->update($validated);

        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil diupdate!');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        if ($kendaraan->titipan()->whereNull('tgl_berakhir')->exists()) {
            return back()->with('error', 'Kendaraan sedang dititipkan, tidak bisa dihapus!');
        }

        $kendaraan->delete();
        
        return redirect()->route('kendaraan.index')
            ->with('success', 'Kendaraan berhasil dihapus!');
    }
}