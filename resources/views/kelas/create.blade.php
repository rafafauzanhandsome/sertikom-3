<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Tambah Kelas</h2>

    <form action="{{ route('kelas.store') }}" method="POST"
        class="space-y-4 bg-gray-800 text-white p-5 rounded-lg shadow">
        @csrf

        <div>
            <label class="block mb-1">Nama Kelas</label>
            <input type="text" name="nama_kelas"
                class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600">
        </div>

        <div>
            <label class="block mb-1">Level Kelas</label>
            <input type="text" name="level_kelas" placeholder="10 / 11 / 12"
                class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600">
        </div>


        <div>
            <label class="block mb-1">Jurusan</label>
            <select name="jurusan_id" class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600">
                <option value="">-- Pilih Jurusan --</option>
                @foreach ($jurusan as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_jurusan }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('kelas.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                Simpan
            </button>
        </div>

    </form>

</x-app-layout>