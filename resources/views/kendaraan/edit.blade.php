<x-app-layout>
    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h1 class="text-2xl font-bold mb-6">Edit Kendaraan</h1>

                <form action="{{ route('kendaraan.update', $kendaraan) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Merk</label>
                            <input type="text" name="merk" value="{{ old('merk', $kendaraan->merk) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                            @error('merk') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jenis</label>
                            <input type="text" name="jenis" value="{{ old('jenis', $kendaraan->jenis) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Kendaraan</label>
                            <input type="text" name="nama" value="{{ old('nama', $kendaraan->nama) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm" required>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">No. Polisi</label>
                            <input type="text" name="nopol" value="{{ old('nopol', $kendaraan->nopol) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm font-bold" required>
                            @error('nopol') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mt-8 flex gap-4">
                        <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                            Update Kendaraan
                        </button>
                        <a href="{{ route('kendaraan.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>