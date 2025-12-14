<x-app-layout>
    <div class="mb-6 flex justify-between items-center">
        <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">Data Tahun Ajar</h2>

        {{-- ALERT SUCCESS --}}
        @if (session('success'))
            <div class="bg-green-600/80 p-3 rounded-lg mb-4 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <a href="{{ route('tahun-ajar.create') }}"
            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg">
            + Tambah Tahun Ajar
        </a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow rounded-lg p-6">
        <table class="min-w-full text-left text-gray-700 dark:text-gray-200">
            <thead>
                <tr class="border-b border-gray-300 dark:border-gray-700">
                    <th class="py-3 px-2">No</th>
                    <th class="py-3 px-2">Kode Tahun Ajar</th>
                    <th class="py-3 px-2">Nama Tahun Ajar</th>
                    <th class="py-3 px-2 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($tahun as $item)
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-2 px-2">{{ $loop->iteration }}</td>
                        <td class="py-2 px-2">{{ $item->kode_tahun_ajar }}</td>
                        <td class="py-2 px-2">{{ $item->nama_tahun_ajar }}</td>

                        <td class="py-2 px-2 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('tahun-ajar.edit', $item->id) }}"
                                    class="px-4 py-1.5 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-md transition">
                                    Edit
                                </a>

                                <form action="{{ route('tahun-ajar.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-1.5 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-4 text-center text-gray-400">
                            Belum ada data Tahun Ajar
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>