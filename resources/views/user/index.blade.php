<x-app-layout>
    <div class="max-w-6xl mx-auto bg-gray-900 p-6 rounded-2xl shadow-lg text-white">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-3xl font-bold">Manajemen User</h2>

            <a href="{{ route('user.create') }}"
               class="px-4 py-2 bg-blue-600 hover:bg-blue-700 rounded-xl shadow transition font-semibold">
                + Tambah User
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-600/80 p-3 rounded-lg mb-4 font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-gray-700">
            <table class="w-full text-left">
                <thead class="bg-gray-800">
                    <tr>
                        <th class="p-3">No</th>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Role</th>
                        <th class="p-3 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse ($data as $item)
                    <tr class="border-t border-gray-700 hover:bg-gray-800 transition">
                        <td class="p-3">{{ $loop->iteration }}</td>
                        <td class="p-3">{{ $item->name }}</td>
                        <td class="p-3">{{ $item->email }}</td>

                        <td class="p-3">
                            <span class="px-3 py-1 text-sm rounded-lg font-semibold
                                {{ $item->role == 'admin' ? 'bg-red-600' : 'bg-blue-600' }}">
                                {{ ucfirst($item->role) }}
                            </span>
                        </td>

                        <td class="p-3 text-center flex justify-center gap-2">
                            <a href="{{ route('user.edit', $item->id) }}"
                               class="px-3 py-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded-lg text-sm font-semibold shadow transition">
                                 Edit
                            </a>

                            <form action="{{ route('user.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin hapus user ini?')">
                                @csrf
                                @method('DELETE')
                                <button class="px-3 py-1.5 bg-red-600 hover:bg-red-700 rounded-lg text-sm font-semibold shadow transition">
                                     Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-4 text-center text-gray-400">Belum ada user terdaftar</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $data->links() }}
        </div>
    </div>
</x-app-layout>
