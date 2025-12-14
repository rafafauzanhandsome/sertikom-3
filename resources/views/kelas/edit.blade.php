<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Edit Kelas</h2>

    <form action="{{ route('kelas.update', $kelas) }}" method="POST"
        class="space-y-4 bg-gray-800 text-white p-5 rounded-lg shadow">
        @csrf
        @method('PUT')

        <div>
            <label class="block mb-1">Nama Kelas</label>
            <input type="text" name="nama_kelas" value="{{ $kelas->nama_kelas }}"
                class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600">
        </div>

        <div>
            <label class="block mb-1">Level Kelas</label>
            <input type="number" name="level_kelas" min="10" max="12" value="{{ $kelas->level_kelas }}"
                class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600">
        </div>

        <div>
            <label class="block mb-1">Jurusan</label>
            <select name="jurusan_id" class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600">
                @foreach ($jurusan as $item)
                    <option value="{{ $item->id }}" {{ $item->id == $kelas->jurusan_id ? 'selected' : '' }}>
                        {{ $item->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('kelas.index') }}" class="px-4 py-2 bg-gray-600 text-white rounded-md">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                Update
            </button>
        </div>

    </form>

</x-app-layout>
