<x-app-layout>
    <div class="max-w-4xl mx-auto bg-gray-900 p-6 rounded-2xl shadow-lg text-white">

        <h2 class="text-3xl font-bold mb-6 tracking-wide">Edit User</h2>

        @if ($errors->any())
            <div class="bg-red-600/80 p-3 rounded-lg mb-4 text-sm">
                <ul class="list-disc pl-4 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('user.update', $user->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label class="block font-medium mb-1">Nama User</label>
                <input type="text"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    class="w-full px-4 py-2.5 bg-gray-800 rounded-xl border border-gray-700
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-600 transition">
            </div>

            {{-- Email --}}
            <div>
                <label class="block font-medium mb-1">Email</label>
                <input type="email"
                    name="email"
                    value="{{ old('email', $user->email) }}"
                    class="w-full px-4 py-2.5 bg-gray-800 rounded-xl border border-gray-700
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-600 transition">
            </div>

            {{-- Password --}}
            <div>
                <label class="block font-medium mb-1">Password (Opsional)</label>
                <div class="relative">
                    <input type="password" name="password" id="passwordInput"
                        placeholder="Kosongkan jika tidak mengubah password"
                        class="w-full pr-12 px-4 py-2.5 bg-gray-800 rounded-xl border border-gray-700
                               focus:border-blue-500 focus:ring-2 focus:ring-blue-600 transition">

                    {{-- 👁 Icon mata rapi di dalam input --}}
                    <button type="button"
                        id="togglePassword"
                        class="absolute right-4 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-200 transition text-lg">
                        👁️
                    </button>
                </div>
            </div>

            {{-- Role --}}
            <div>
                <label class="block font-medium mb-1">Role User</label>
                <select name="role"
                    class="w-full px-4 py-2.5 bg-gray-800 rounded-xl border border-gray-700
                           focus:border-blue-500 focus:ring-2 focus:ring-blue-600 transition">
                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="operator" {{ $user->role == 'operator' ? 'selected' : '' }}>Operator</option>
                </select>
            </div>

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('user.index') }}"
                    class="px-4 py-2.5 bg-gray-700 hover:bg-gray-600 rounded-xl font-medium transition">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 rounded-xl font-semibold shadow-md transition">
                    Simpan
                </button>
            </div>

        </form>
    </div>

    {{-- Script: Show/Hide Password --}}
    <script>
        document.getElementById('togglePassword').addEventListener('click', () => {
            const input = document.getElementById('passwordInput');
            input.type = input.type === "password" ? "text" : "password";
        });
    </script>
</x-app-layout>
