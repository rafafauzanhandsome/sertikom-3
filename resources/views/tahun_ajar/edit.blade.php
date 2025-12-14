<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Edit Tahun Ajar</h2>

    <form action="{{ route('tahun-ajar.update', $tahun_ajar->id) }}" method="POST"
        class="space-y-4 bg-gray-800 text-white p-5 rounded-lg shadow">
        @csrf
        @method('PUT')

        <div>
            <label class="block font-medium mb-1">Kode Tahun Ajar</label>
            <input type="text" name="kode_tahun_ajar" value="{{ $tahun_ajar->kode_tahun_ajar }}"
                class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block font-medium mb-1">Nama Tahun Ajar</label>
            <input type="text" name="nama_tahun_ajar" value="{{ $tahun_ajar->nama_tahun_ajar }}"
                class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div class="flex justify-end gap-2">
            <a href="{{ route('tahun-ajar.index') }}"
               class="px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white rounded-md">
                Batal
            </a>

            <button type="submit"
                class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                Update
            </button>
        </div>

    </form>

</x-app-layout>
