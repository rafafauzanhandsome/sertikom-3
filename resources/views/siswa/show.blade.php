<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Detail Siswa</h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

        {{-- DATA SISWA --}}
        <div class="bg-gray-800 p-5 rounded-lg shadow text-white md:col-span-2">
            <h3 class="text-lg font-bold mb-3">Informasi Siswa</h3>

            <div class="space-y-2">
                <p><strong>NISN :</strong> {{ $siswa->nisn }}</p>
                <p><strong>Nama :</strong> {{ $siswa->nama_lengkap }}</p>
                <p><strong>Jenis Kelamin :</strong> {{ $siswa->jenis_kelamin }}</p>
                <p><strong>Tanggal Lahir :</strong> {{ $siswa->tanggal_lahir }}</p>
                <p><strong>Alamat :</strong> {{ $siswa->alamat }}</p>
                <p><strong>Kelas Saat Ini :</strong> {{ $siswa->kelas->nama_kelas }}</p>
                <p><strong>Tahun Ajar :</strong> {{ $siswa->tahunAjar->nama_tahun_ajar }}</p>
            </div>

            <h3 class="text-lg font-bold mt-6 mb-2">Riwayat Kelas</h3>
            <table class="w-full border border-gray-600 text-sm">
                <tr class="bg-gray-700 text-center">
                    <th class="p-2">Kelas</th>
                    <th class="p-2">Tahun Ajar</th>
                    <th class="p-2">Status</th>
                </tr>

                @foreach ($siswa->kelasDetails as $detail)
                    <tr class="border-t border-gray-700 text-center">
                        <td class="p-2">{{ $detail->kelas->nama_kelas }}</td>
                        <td class="p-2">{{ $detail->tahunAjar->nama_tahun_ajar }}</td>
                        <td class="p-2">{{ $detail->status }}</td>
                    </tr>
                @endforeach
            </table>

        </div>


        {{-- FORM PINDAH KELAS --}}
        <div class="bg-gray-800 p-5 rounded-lg shadow text-white">
            <h3 class="text-lg font-bold mb-3">Naik Kelas / Ganti Tahun</h3>

            <form action="{{ route('siswa.changeClass', $siswa->id) }}" method="POST" class="space-y-3">
                @csrf

                <select name="kelas_id" class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600">
                    <option value="">-- Pilih Kelas Baru --</option>
                    @foreach ($kelas as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                    @endforeach
                </select>

                <select name="tahun_ajar_id" class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600">
                    <option value="">-- Pilih Tahun Ajar Baru --</option>
                    @foreach ($tahun as $t)
                        <option value="{{ $t->id }}">{{ $t->nama_tahun_ajar }}</option>
                    @endforeach
                </select>



                <div class="flex justify-end gap-2 mt-4">
                    <a href="{{ route('siswa.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-md">
                        Kembali
                    </a>

                    <button type="submit"
                        class="w-full px-4 py-2 rounded-md bg-blue-600 hover:bg-blue-700 text-white font-bold">
                        Simpan Perubahan
                    </button>

                </div>
            </form>
        </div>

    </div>

</x-app-layout>