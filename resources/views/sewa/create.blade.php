<x-app-layout>
    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">Sewa Kendaraan</h1>

                <form action="{{ route('sewa.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pilih Kendaraan (yang tersedia)</label>
                            <select name="id_titip" class="mt-1 block w-full rounded-md border-gray-300" required>
                                <option value="">-- Pilih Kendaraan --</option>
                                @foreach($titipans as $t)
                                    <option value="{{ $t->id_titip }}">
                                        {{ $t->kendaraan->nopol }} - {{ $t->kendaraan->merk }} {{ $t->kendaraan->nama }}
                                        (Rp {{ number_format($t->harga_sewa) }}/hari)
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Mulai</label>
                            <input type="date" name="tgl_awal" value="{{ old('tgl_awal', now()->format('Y-m-d')) }}"
                                   min="{{ now()->format('Y-m-d') }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                            @error('tgl_awal') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Selesai</label>
                            <input type="date" name="tgl_akhir" value="{{ old('tgl_akhir') }}"
                                   min="{{ old('tgl_awal', now()->format('Y-m-d')) }}" class="mt-1 block w-full rounded-md border-gray-300" required>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Proses Sewa
                        </button>
                        <a href="{{ route('sewa.index') }}" class="bg-gray-500 text-white px-6 py-2586 rounded">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>