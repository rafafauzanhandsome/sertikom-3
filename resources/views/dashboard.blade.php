<x-app-layout>
    <div class="max-w-7xl mx-auto">

        <h2 class="text-2xl font-bold mb-6 text-white">Dashboard Admin</h2>

        {{-- CARD COUNTER --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-blue-600 text-white p-6 rounded-xl shadow-lg">
                <h5 class="text-lg">Total Siswa</h5>
                <p class="text-3xl font-bold">{{ \App\Models\Siswa::count() }}</p>
            </div>

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow-lg">
                <h5 class="text-lg">Total Jurusan</h5>
                <p class="text-3xl font-bold">{{ \App\Models\Jurusan::count() }}</p>
            </div>

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow-lg">
                <h5 class="text-lg">Total Kelas</h5>
                <p class="text-3xl font-bold">{{ \App\Models\Kelas::count() }}</p>
            </div>

            <div class="bg-blue-600 text-white p-6 rounded-xl shadow-lg">
                <h5 class="text-lg">Total User</h5>
                <p class="text-3xl font-bold">{{ \App\Models\User::count() }}</p>
            </div>
        </div>

        {{-- SISWA TERBARU --}}
        <div class="bg-gray-800 p-6 rounded-2xl shadow-lg text-white">
            <h3 class="text-xl font-bold mb-4">Siswa Terbaru</h3>

            <table class="w-full text-left border border-gray-700 rounded-lg overflow-hidden">
                <thead class="bg-gray-700">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Kelas</th>
                        <th class="p-3">Jurusan</th>

                    </tr>
                </thead>

                <tbody>
                    @foreach ($siswa as $item)
                        <tr class="border-t border-gray-700 hover:bg-gray-800 transition">
                            <td class="p-3">{{ $item->nama_lengkap }}</td>

                            <td class="p-3">
                                {{ $item->kelasDetails->first()->kelas->nama_kelas ?? '-' }}
                            </td>

                            <td class="p-3">
                                {{ $item->jurusan->nama_jurusan }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4 text-right">
                <a href="{{ route('siswa.index') }}" class="text-blue-400 hover:text-blue-500 font-medium">
                    Lihat semua siswa →
                </a>
            </div>
        </div>
    </div>
</x-app-layout>