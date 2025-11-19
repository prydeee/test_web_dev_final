<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">Detail Kendaraan</h1>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-lg">
                    <div><strong>Merk:</strong></div>
                    <div>{{ $kendaraan->merk }}</div>

                    <div><strong>Jenis:</strong></div>
                    <div>{{ $kendaraan->jenis }}</div>

                    <div><strong>Nama:</strong></div>
                    <div>{{ $kendaraan->nama }}</div>

                    <div><strong>No. Polisi:</strong></div>
                    <div class="font-bold text-blue-600">{{ $kendaraan->nopol }}</div>

                    <div><strong>Dititipkan?</strong></div>
                    <div>
                        @if($kendaraan->titipan->where('tgl_berakhir', null)->count() > 0)
                            <span class="text-green-600 font-bold">YA (Aktif)</span>
                        @else
                            <span class="text-gray-500">Tidak / sudah diambil</span>
                        @endif
                    </div>
                </div>

                <div class="mt-8">
                    <a href="{{ route('kendaraan.edit', $kendaraan) }}" class="bg-yellow-600 text-white px-4 py-2 rounded mr-2">
                        Edit
                    </a>
                    <a href="{{ route('kendaraan.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded">
                        Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>