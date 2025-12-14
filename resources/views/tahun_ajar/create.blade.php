<x-app-layout>
    <div class="max-w-3xl mx-auto bg-white dark:bg-gray-800 p-6 rounded-lg shadow">

        <h2 class="text-2xl font-bold mb-6 text-gray-800 dark:text-gray-200">
            Tambah Tahun Ajar
        </h2>

        <form action="{{ route('tahun-ajar.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Kode Tahun Ajar
                </label>
                <input type="text" name="kode_tahun_ajar" value="{{ old('kode_tahun_ajar') }}"
                    class="w-full px-3 py-2 bg-gray-700 rounded-md">

                @error('kode_tahun_ajar')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

            </div>

            <div class="mb-4">
                <label class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
                    Nama Tahun Ajar
                </label>
                <input type="text" name="nama_tahun_ajar"
                    class="w-full p-2 border rounded-lg dark:bg-gray-700 dark:text-white"
                    placeholder="Contoh: 2025 / 2026" required>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('tahun-ajar.index') }}"
                    class="px-4 py-2 rounded-lg bg-gray-500 hover:bg-red-600 text-white">
                    Kembali
                </a>

                <button type="submit" class="px-4 py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>