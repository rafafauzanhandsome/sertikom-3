<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Tambah Siswa</h2>

    {{-- Error message --}}
    @if ($errors->any())
        <div class="bg-red-600 text-white p-3 rounded mb-3">
            <ul class="text-sm list-disc pl-4">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('siswa.store') }}" method="POST"
        class="space-y-4 bg-gray-800 text-white p-5 rounded-lg shadow">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">NISN</label>
                <input type="text" name="nisn" value="{{ old('nisn') }}" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-medium mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
            </div>
        </div>

        <div>
            <label class="block font-medium mb-1">Alamat</label>
            <textarea name="alamat" rows="3" required
                class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">{{ old('alamat') }}</textarea>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
            </div>

            <div>
                <label class="block font-medium mb-1">Jenis Kelamin</label>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-1">
                        <input type="radio" name="jenis_kelamin" value="Laki-Laki" {{ old('jenis_kelamin') == 'Laki-Laki' ? 'checked' : '' }} required>
                        Laki-Laki
                    </label>
                    <label class="flex items-center gap-1">
                        <input type="radio" name="jenis_kelamin" value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'checked' : '' }}>
                        Perempuan
                    </label>
                </div>
            </div>
        </div>

        {{-- Jurusan --}}
        <div>
            <label class="block font-medium mb-1">Jurusan</label>
            <select name="jurusan_id" required
                class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
                <option value="">-- Pilih Jurusan --</option>
                @foreach ($jurusan as $j)
                    <option value="{{ $j->id }}" {{ old('jurusan_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->nama_jurusan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            {{-- Kelas --}}
            <div>
                <label class="block font-medium mb-1">Kelas</label>
                <select name="kelas_id" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}" {{ old('kelas_id') == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tahun Ajar --}}
            <div>
                <label class="block font-medium mb-1">Tahun Ajar</label>
                <select name="tahun_ajar_id" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 text-white border-gray-600 focus:ring-blue-500">
                    <option value="">-- Pilih Tahun Ajar --</option>
                    @foreach ($tahun as $t)
                        <option value="{{ $t->id }}" class="bg-gray-700 text-white" {{ old('tahun_ajar_id') == $t->id ? 'selected' : '' }}>
                            {{ $t->nama_tahun_ajar }}
                        </option>
                    @endforeach
                </select>
            </div>

        </div>

        <div class="flex justify-end gap-2 mt-4">
            <a href="{{ route('siswa.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-md">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                Simpan
            </button>
        </div>

    </form>

</x-app-layout>