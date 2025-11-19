<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">Penitipan Kendaraan</h1>
                        <a href="{{ route('titipan.create') }}" 
                           class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
                            + Titip Kendaraan Baru
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nopol</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kendaraan</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tgl Titip</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Harga/Hari</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($titipans as $i => $t)
                                    <tr class="{{ $i % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-gray-100 transition">
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $i + 1 }}</td>
                                        <td class="px-6 py-4 font-bold text-blue-600 text-lg">{{ $t->kendaraan->nopol }}</td>
                                        <td class="px-6 py-4 text-gray-800">
                                            {{ $t->kendaraan->merk }} {{ $t->kendaraan->nama }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 font-medium">
                                            {{ \Carbon\Carbon::parse($t->tgl_titip)->translatedFormat('d F Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-900 font-semibold">
                                            Rp {{ number_format($t->harga_sewa) }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if(is_null($t->tgl_berakhir))
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold text-green-800 bg-green-100">
                                                    AKTIF
                                                </span>
                                            @else
                                                <div class="text-center">
                                                    <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-medium text-gray-600 bg-gray-100">
                                                        SELESAI
                                                    </span>
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        {{ \Carbon\Carbon::parse($t->tgl_berakhir)->translatedFormat('d F Y') }}
                                                    </p>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center space-x-2">
                                            @if(is_null($t->tgl_berakhir))
                                                <form action="{{ route('titipan.selesaikan', $t) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                            onclick="return confirm('Selesaikan penitipan hari ini?')"
                                                            class="bg-emerald-600 text-white px-5 py-2 rounded-lg text-sm hover:bg-emerald-700 transition">
                                                        Selesaikan
                                                    </button>
                                                </form>
                                            @endif

                                            @if(!$t->sewas()->exists())
                                                <form action="{{ route('titipan.destroy', $t) }}" method="POST" class="inline">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                            onclick="return confirm('Hapus data penitipan ini?')"
                                                            class="text-red-600 hover:text-red-800 text-sm font-medium">
                                                        Hapus
                                                    </button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-12 text-gray-500">
                                            <div class="text-lg">Belum ada data penitipan kendaraan</div>
                                            <p class="mt-2 text-sm">Mulai titipkan kendaraan pertama Anda!</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>