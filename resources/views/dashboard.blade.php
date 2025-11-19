<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-semibold text-gray-800">
            Dashboard Penitipan & Penyewaan Kendaraan
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-6 border border-blue-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-blue-700">Total Dititipkan Aktif</p>
                                    <p class="text-4xl font-bold text-blue-900 mt-2">{{ $totalAktif }}</p>
                                    <p class="text-xs text-blue-600 mt-1">kendaraan aktif</p>
                                </div>
                                <div class="bg-blue-600 text-white p-4 rounded-xl">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-green-700">Siap Disewa</p>
                                    <p class="text-4xl font-bold text-green-900 mt-2">{{ $tersedia }}</p>
                                    <p class="text-xs text-green-600 mt-1">tersedia sekarang</p>
                                </div>
                                <div class="bg-green-600 text-white p-4 rounded-xl">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-6 border border-red-200">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-sm font-medium text-red-700">Sedang Disewa</p>
                                    <p class="text-4xl font-bold text-red-900 mt-2">{{ $sedangDisewa }}</p>
                                    <p class="text-xs text-red-600 mt-1">hari ini</p>
                                </div>
                                <div class="bg-red-600 text-white p-4 rounded-xl">
                                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-gray-200 pt-8">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Transaksi Sewa Terbaru (7 Hari Terakhir)</h3>

                        @if($recentSewa->count() > 0)
                            <div class="space-y-4">
                                @foreach($recentSewa as $s)
                                    @php
                                        $awal = \Carbon\Carbon::parse($s->tgl_awal);
                                        $akhir = \Carbon\Carbon::parse($s->tgl_akhir);
                                    @endphp
                                    <div class="flex items-center justify-between p-5 bg-gray-50 rounded-xl border border-gray-200 hover:bg-gray-100 hover:border-gray-300 transition">
                                        <div class="flex items-center space-x-5">
                                            <div class="bg-blue-600 text-white font-bold w-14 h-14 rounded-xl flex items-center justify-center text-lg">
                                                {{ substr($s->titipan->kendaraan->nopol, 0, 2) }}
                                            </div>
                                            <div>
                                                <p class="font-semibold text-gray-900">
                                                    {{ $s->titipan->kendaraan->nopol }} - {{ $s->titipan->kendaraan->merk }} {{ $s->titipan->kendaraan->nama }}
                                                </p>
                                                <p class="text-sm text-gray-600 mt-1">
                                                    {{ $awal->translatedFormat('d F Y') }} → {{ $akhir->translatedFormat('d F Y') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div>
                                            @if(now()->between($awal, $akhir))
                                                <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-bold text-red-800 bg-red-100">
                                                    Sedang Disewa
                                                </span>
                                            @else
                                                <span class="text-gray-500 text-sm font-medium">Selesai</span>
                                            @endif
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-16 bg-gray-50 rounded-xl border-2 border-dashed border-gray-300">
                                <div class="bg-gray-200 border-2 border-dashed rounded-xl w-20 h-20 mx-auto mb-4"></div>
                                <p class="text-gray-600 font-medium">Belum ada transaksi sewa baru</p>
                                <p class="text-gray-400 text-sm mt-1">Transaksi dalam 7 hari terakhir akan muncul di sini</p>
                            </div>
                        @endif
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>