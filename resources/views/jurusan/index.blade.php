<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Data Jurusan</h2>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="bg-green-600/80 p-3 rounded-lg mb-4 font-medium">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-4 flex justify-end">
        <a href="{{ route('jurusan.create') }}" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
            + Tambah Jurusan
        </a>
    </div>

    <div class="bg-gray-800 text-white p-5 rounded-lg shadow">
        <table class="w-full text-left">
            <thead>
                <tr class="border-b border-gray-600">
                    <th class="py-2 px-2">Kode Jurusan</th>
                    <th class="py-2 px-2">Nama Jurusan</th>
                    <th class="py-2 px-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($data as $item)
                    <tr class="border-b border-gray-700">
                        <td class="py-2 px-2">{{ $item->kode_jurusan }}</td>
                        <td class="py-2 px-2">{{ $item->nama_jurusan }}</td>
                        <td class="py-2 px-2 text-center flex justify-center gap-2">

                            <a href="{{ route('jurusan.edit', $item->id) }}"
                                class="px-3 py-1 text-sm bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                                Edit
                            </a>

                            <form action="{{ route('jurusan.destroy', $item->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1 text-sm bg-red-600 hover:bg-red-700 text-white rounded-md"
                                    onclick="return confirm('Hapus data ini?')">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="py-2 text-center text-gray-400">Tidak ada data</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            {{ $data->links() }}
        </div>
    </div>

</x-app-layout>