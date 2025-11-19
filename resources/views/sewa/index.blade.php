<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">Daftar Penyewaan Kendaraan</h1>
                        <a href="{{ route('sewa.create') }}"
                           class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
                            + Sewa Kendaraan
                        </a>
                    </div>

                    @if(session('success'))
                        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">No</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nopol</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Kendaraan</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Periode Sewa</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($sewas as $i => $s)
                                    @php
                                        $awal = \Carbon\Carbon::parse($s->tgl_awal);
                                        $akhir = \Carbon\Carbon::parse($s->tgl_akhir);
                                        $sedangDisewa = now()->between($awal, $akhir);
                                    @endphp
                                    <tr class="{{ $i % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-gray-100 transition">
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $i + 1 }}</td>
                                        <td class="px-6 py-4 font-bold text-blue-600 text-lg">
                                            {{ $s->titipan->kendaraan->nopol }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-800">
                                            {{ $s->titipan->kendaraan->merk }} {{ $s->titipan->kendaraan->nama }}
                                        </td>
                                        <td class="px-6 py-4 text-gray-700 font-medium">
                                            {{ $awal->translatedFormat('d F Y') }} → {{ $akhir->translatedFormat('d F Y') }}
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if($sedangDisewa)
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold text-red-800 bg-red-100">
                                                    SEDANG DISEWA
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-xs font-medium text-gray-600 bg-gray-100">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            <form action="{{ route('sewa.destroy', $s) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Yakin hapus transaksi ini?')"
                                                        class="text-red-600 hover:text-red-800 font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-12 text-gray-500">
                                            <div class="text-lg">Belum ada transaksi penyewaan</div>
                                            <p class="mt-2 text-sm">Mulai sewakan kendaraan yang sudah dititipkan!</p>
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