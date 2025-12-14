<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Data Kelas</h2>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="bg-green-600/80 p-3 rounded-lg mb-4 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-end mb-4">
        <a href="{{ route('kelas.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
            + Tambah Kelas
        </a>
    </div>

    <div class="bg-gray-800 text-white p-5 rounded-lg shadow">
        <table class="w-full table-auto">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2 px-3 text-left">Nama Kelas</th>
                    <th class="py-2 px-3 text-left">Level</th>
                    <th class="py-2 px-3 text-left">Jurusan</th>
                    <th class="py-2 px-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-3">{{ $item->nama_kelas }}</td>
                        <td class="py-2 px-3">{{ $item->level_kelas }}</td>
                        <td class="py-2 px-3">{{ $item->jurusan->nama_jurusan }}</td>

                        <td class="py-2 px-3 text-center">
                            <div class="flex justify-center gap-2">
                                <a href="{{ route('kelas.edit', $item->id) }}"
                                    class="px-4 py-1.5 text-sm bg-blue-600 hover:bg-blue-700 rounded-md text-white">
                                    Edit
                                </a>

                                <form action="{{ route('kelas.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="px-4 py-1.5 text-sm bg-red-600 hover:bg-red-700 rounded-md text-white">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="py-3 px-3 text-center text-gray-400" colspan="5">Tidak ada data kelas</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</x-app-layout>