<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">Titip Kendaraan Baru</h1>

                <form action="{{ route('titipan.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pilih Kendaraan</label>
                            <select name="id_kendaraan" class="mt-1 block w-full rounded-md border-gray-300" required>
                                <option value="">-- Pilih Kendaraan --</option>
                                @foreach($kendaraans as $k)
                                    <option value="{{ $k->id_kendaraan }}">{{ $k->nopol }} - {{ $k->merk }} {{ $k->nama }}</option>
                                @endforeach
                            </select>
                            @error('id_kendaraan') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Harga Sewa / Hari</label>
                            <input type="number" name="harga_sewa" value="{{ old('harga_sewa', 500000) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300" required>
                        </div>
                    </div>

                    <div class="mt-8 flex gap-4">
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                            Titipkan Sekarang
                        </button>
                        <a href="{{ route('titipan.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>