<x-app-layout>
    <div class="max-w-5xl mx-auto bg-gray-800 p-6 rounded-lg shadow-lg text-white">
        <h2 class="text-2xl font-bold mb-6">Edit Data Siswa</h2>

        <form action="{{ route('siswa.update', $siswa->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block mb-1 font-semibold">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn', $siswa->nisn) }}"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600 focus:ring-blue-500">
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Jenis Kelamin</label>
                    <select name="jenis_kelamin"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600 focus:ring-blue-500">
                        <option value="Laki-laki" {{ $siswa->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }}>
                            Laki-Laki
                        </option>
                        <option value="Perempuan" {{ $siswa->jenis_kelamin == 'Perempuan' ? 'selected' : '' }}>
                            Perempuan
                        </option>
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir) }}"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600">
                </div>
            </div>

            <div>
                <label class="block mb-1 font-semibold">Alamat</label>
                <textarea name="alamat" rows="3"
                    class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600 focus:ring-blue-500">{{ old('alamat', $siswa->alamat) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                <div>
                    <label class="block mb-1 font-semibold">Jurusan</label>
                    <select name="jurusan_id"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600">
                        @foreach ($jurusan as $j)
                            <option value="{{ $j->id }}" {{ $siswa->jurusan_id == $j->id ? 'selected' : '' }}>
                                {{ $j->nama_jurusan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Kelas</label>
                    <select name="kelas_id"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600">
                        @foreach ($kelas as $k)
                            <option value="{{ $k->id }}" {{ $siswa->kelas_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block mb-1 font-semibold">Tahun Ajar</label>
                    <select name="tahun_ajar_id"
                        class="w-full px-3 py-2 bg-gray-700 rounded-md border-gray-600">
                        @foreach ($tahun as $t)
                            <option value="{{ $t->id }}" {{ $siswa->tahun_ajar_id == $t->id ? 'selected' : '' }}>
                                {{ $t->nama_tahun_ajar }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6">
                <a href="{{ route('siswa.index') }}"
                    class="px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-md font-semibold">
                    Kembali
                </a>

                <button type="submit"
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 rounded-md font-bold shadow-md transition">
                    Simpan
                </button>
            </div>

        </form>
    </div>
</x-app-layout>
