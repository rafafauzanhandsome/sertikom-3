<x-app-layout>

    <h2 class="text-xl font-semibold mb-4 text-white">Tambah User</h2>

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

    <form action="{{ route('user.store') }}" method="POST"
        class="space-y-4 bg-gray-800 text-white p-5 rounded-lg shadow">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

            {{-- Username / Nama --}}
            <div>
                <label class="block font-medium mb-1">Nama User</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
            </div>

            {{-- Email --}}
            <div>
                <label class="block font-medium mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                    class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500">
            </div>

        </div>

        {{-- Password --}}
        <div>
            <label class="block font-medium mb-1">Password</label>
            <input type="password" name="password" required minlength="6"
                class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500"
                placeholder="Minimal 6 karakter">
        </div>

        {{-- Role --}}
        <div>
            <label class="block font-medium mb-1">Role User</label>
            <select name="role" required
                class="w-full px-3 py-2 rounded-md bg-gray-700 border-gray-600 focus:ring-blue-500 cursor-pointer">
                <option value="">-- Pilih Role --</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="operator" {{ old('role') == 'operator' ? 'selected' : '' }}>Operator</option>
            </select>
        </div>

        <div class="flex justify-end gap-2 mt-4">
            <a href="{{ route('user.index') }}" class="px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-md">
                Batal
            </a>
            <button type="submit" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-md">
                Simpan
            </button>
        </div>

    </form>

</x-app-layout>
