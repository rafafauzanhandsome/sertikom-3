<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Data Siswa</h2>

    {{-- ALERT SUCCESS --}}
    @if (session('success'))
        <div class="bg-green-600/80 p-3 rounded-lg mb-4 font-medium">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="bg-gray-800 p-5 rounded-lg text-white shadow mb-4">

        <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-5">

            <div class="relative">
                <input type="text" name="search" placeholder=" Cari nama / NISN..." value="{{ request('search') }}"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 placeholder-gray-300">
            </div>

            <div class="relative">
                <select name="kelas"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 cursor-pointer">
                    <option value=""> Pilih Kelas</option>
                    @foreach (\App\Models\Kelas::all() as $k)
                        <option value="{{ $k->id }}" {{ request('kelas') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="relative">
                <select name="jurusan"
                    class="w-full px-4 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white focus:ring-2 focus:ring-blue-500 cursor-pointer">
                    <option value=""> Pilih Jurusan</option>
                    @foreach (\App\Models\Jurusan::all() as $j)
                        <option value="{{ $j->id }}" {{ request('jurusan') == $j->id ? 'selected' : '' }}>
                            {{ $j->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-lg font-semibold transition text-white shadow">
                Cari
            </button>

        </form>



        <div class="flex justify-end mb-4">
            <a href="{{ route('siswa.create') }}"
                class="px-4 py-2 bg-blue-600 hover:hover:bg-blue-700 text-white rounded-md">
                + Tambah Siswa
            </a>
        </div>

        <table class="w-full text-left border border-gray-700">
            <thead class="bg-gray-700">
                <tr>
                    <th class="p-2">No</th>
                    <th class="p-2">NISN</th>
                    <th class="p-2">Nama</th>
                    <th class="p-2">Kelas</th>
                    <th class="p-2">Jurusan</th>
                    <th class="p-2 text-center">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($data as $item)
                    <tr class="border-t border-gray-700">
                        <td class="p-2">{{ $loop->iteration }}</td>
                        <td class="p-2">{{ $item->nisn }}</td>
                        <td class="p-2">{{ $item->nama_lengkap }}</td>
                        <td class="p-2">
                            {{ $item->kelasDetails->first()->kelas->nama_kelas ?? '-' }}
                        </td>


                        <td class="p-2">{{ $item->jurusan->nama_jurusan }}</td>

                        <td class="p-2 text-center flex justify-center gap-2">

                            <a href="{{ route('siswa.show', $item->id) }}"
                                class="px-4 py-2 bg-blue-600 hover:bg-indigo-700 text-white rounded-md font-semibold text-sm transition">
                                Detail
                            </a>

                            <a href="{{ route('siswa.edit', $item->id) }}"
                                class="px-4 py-2 bg-indigo-600 hover:bg-blue-600 text-white rounded-md font-semibold text-sm">
                                Edit
                            </a>

                            <form action="{{ route('siswa.destroy', $item->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin hapus?')" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-md font-semibold text-sm">
                                    Hapus
                                </button>
                            </form>

                        </td>


                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="p-3 text-center text-gray-400">Tidak ada data siswa</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-3">
            {{ $data->links() }}
        </div>

    </div>

</x-app-layout>