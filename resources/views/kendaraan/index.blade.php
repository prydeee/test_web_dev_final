<x-app-layout>
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="flex justify-between items-center mb-6">
                        <h1 class="text-2xl font-bold">Master Kendaraan</h1>
                        <a href="{{ route('kendaraan.create') }}"
                           class="bg-blue-600 text-white px-5 py-2.5 rounded-lg hover:bg-blue-700 transition">
                            + Tambah Kendaraan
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
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Merk</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Jenis</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Nopol</th>
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($kendaraans as $i => $k)
                                    <tr class="{{ $i % 2 == 0 ? 'bg-white' : 'bg-gray-50' }} hover:bg-gray-100 transition">
                                        <td class="px-6 py-4 text-sm text-gray-900">{{ $i + 1 }}</td>
                                        <td class="px-6 py-4 text-gray-800">{{ $k->merk }}</td>
                                        <td class="px-6 py-4 text-gray-700">{{ $k->jenis }}</td>
                                        <td class="px-6 py-4 font-medium text-gray-900">{{ $k->nama }}</td>
                                        <td class="px-6 py-4 font-bold text-blue-600 text-lg">{{ $k->nopol }}</td>
                                        <td class="px-6 py-4 space-x-4">
                                            <a href="{{ route('kendaraan.show', $k) }}" class="text-indigo-600 hover:text-indigo-800 font-medium">Lihat</a>
                                            <a href="{{ route('kendaraan.edit', $k) }}" class="text-yellow-600 hover:text-yellow-800 font-medium">Edit</a>
                                            <form action="{{ route('kendaraan.destroy', $k) }}" method="POST" class="inline">
                                                @csrf @method('DELETE')
                                                <button type="submit"
                                                        onclick="return confirm('Yakin hapus kendaraan ini?')"
                                                        class="text-red-600 hover:text-red-800 font-medium">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-12 text-gray-500">
                                            <div class="text-lg">Belum ada data kendaraan</div>
                                            <p class="mt-2 text-sm">Tambahkan kendaraan pertama Anda!</p>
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