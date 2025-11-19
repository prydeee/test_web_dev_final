<?php

namespace App\Http\Controllers;

use App\Models\Titipan;
use App\Models\Kendaraan;
use Illuminate\Http\Request;

class TitipanController extends Controller
{
    public function index()
    {
        $titipans = Titipan::with('kendaraan')
            ->latest('tgl_titip')
            ->get();
            
        return view('titipan.index', compact('titipans'));
    }

    public function create()
    {
        $kendaraans = Kendaraan::whereDoesntHave('titipan', function ($q) {
            $q->whereNull('tgl_berakhir');
        })->orderBy('merk')->orderBy('nama')->get();

        return view('titipan.create', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_kendaraan' => 'required|exists:m_kendaraan,id_kendaraan',
            'harga_sewa'   => 'required|integer|min:10000',
        ]);

        $sudahAktif = Titipan::where('id_kendaraan', $validated['id_kendaraan'])
            ->whereNull('tgl_berakhir')
            ->exists();

        if ($sudahAktif) {
            return back()
                ->withInput()
                ->withErrors(['id_kendaraan' => 'Kendaraan ini sedang dititipkan!']);
        }

        Titipan::create([
            'id_kendaraan' => $validated['id_kendaraan'],
            'tgl_titip'    => now()->toDateString(),
            'harga_sewa'   => $validated['harga_sewa'],
            'tgl_berakhir' => null,
        ]);

        return redirect()->route('titipan.index')
            ->with('success', 'Kendaraan berhasil dititipkan!');
    }

    public function selesaikan(Titipan $titipan)
    {
        if ($titipan->tgl_berakhir !== null) {
            return back()->with('error', 'Penitipan sudah selesai sebelumnya!');
        }

        $adaSewaAktif = $titipan->sewas()
            ->where('tgl_akhir', '>=', now()->toDateString())
            ->exists();

        if ($adaSewaAktif) {
            return back()->with('error', 'Tidak bisa diselesaikan: kendaraan sedang disewa!');
        }

        $titipan->update([
            'tgl_berakhir' => now()->toDateString()
        ]);

        return back()->with('success', 
            'Penitipan selesai! Kendaraan diambil kembali pada ' . now()->format('d-m-Y')
        );
    }

    public function destroy(Titipan $titipan)
    {
        if ($titipan->sewas()->exists()) {
            return back()->with('error', 'Tidak bisa hapus: kendaraan pernah/sedang disewa!');
        }

        $titipan->delete();
        
        return back()->with('success', 'Data penitipan dihapus!');
    }
}