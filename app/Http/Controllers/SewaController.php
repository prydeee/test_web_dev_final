<?php

namespace App\Http\Controllers;

use App\Models\Sewa;
use App\Models\Titipan;
use Illuminate\Http\Request;

class SewaController extends Controller
{
    public function index()
    {
        $sewas = Sewa::with(['titipan.kendaraan'])
            ->orderBy('tgl_awal', 'desc')
            ->get();

        return view('sewa.index', compact('sewas'));
    }

    public function create()
    {
        $titipans = Titipan::with('kendaraan')
            ->whereNull('tgl_berakhir')
            ->whereDoesntHave('sewas', function ($q) {
                $q->where('tgl_awal', '<=', now()->toDateString())
                  ->where('tgl_akhir', '>=', now()->toDateString());
            })
            ->get();

        return view('sewa.create', compact('titipans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_titip'  => 'required|exists:trans_titip,id_titip',
            'tgl_awal'  => 'required|date|after_or_equal:today',
            'tgl_akhir' => 'required|date|after_or_equal:tgl_awal',
        ]);

        $titipan = Titipan::findOrFail($validated['id_titip']);
        
        if ($titipan->tgl_berakhir !== null) {
            return back()
                ->withInput()
                ->withErrors(['id_titip' => 'Kendaraan sudah tidak dititipkan!']);
        }

        $bentrok = Sewa::where('id_titip', $validated['id_titip'])
            ->where(function ($q) use ($validated) {
                $q->whereBetween('tgl_awal', [$validated['tgl_awal'], $validated['tgl_akhir']])
                  ->orWhereBetween('tgl_akhir', [$validated['tgl_awal'], $validated['tgl_akhir']])
                  ->orWhere(function($query) use ($validated) {
                      $query->where('tgl_awal', '>=', $validated['tgl_awal'])
                            ->where('tgl_akhir', '<=', $validated['tgl_akhir']);
                  })
                  ->orWhere(function($query) use ($validated) {
                      $query->where('tgl_awal', '<=', $validated['tgl_awal'])
                            ->where('tgl_akhir', '>=', $validated['tgl_akhir']);
                  });
            })
            ->exists();

        if ($bentrok) {
            return back()
                ->withInput()
                ->withErrors(['tgl_awal' => 'Tanggal tersebut sudah disewa! Pilih tanggal lain.']);
        }

        Sewa::create($validated);

        return redirect()->route('sewa.index')
            ->with('success', 'Kendaraan berhasil disewa!');
    }

    public function destroy(Sewa $sewa)
    {
        $sewa->delete();
        
        return redirect()->route('sewa.index')
            ->with('success', 'Transaksi sewa dihapus!');
    }
}