@php
    $active = Request::route()->getName();
@endphp

<div class="flex flex-col justify-between h-full p-6">

    <div>
        <h4 class="text-xl font-bold mb-6 tracking-wide">Admin </h4>

        <ul class="space-y-2">

            <li>
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all duration-300
                   {{ str_contains($active, 'dashboard') ? 'bg-[#00C3FF] text-black shadow-[0_0_12px_#00C3FF]' : 'hover:bg-[#00C3FF] hover:text-black hover:shadow-[0_0_10px_#00C3FF]' }}">
                     <span>Dashboard</span>
                </a>
            </li>

            <li>
                <a href="{{ route('tahun-ajar.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all duration-300
                   {{ str_contains($active, 'tahun-ajar') ? 'bg-[#00C3FF] text-black shadow-[0_0_12px_#00C3FF]' : 'hover:bg-[#00C3FF] hover:text-black hover:shadow-[0_0_10px_#00C3FF]' }}">
                     <span>Tahun Ajar</span>
                </a>
            </li>

            <li>
                <a href="{{ route('jurusan.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all duration-300
                   {{ str_contains($active, 'jurusan') ? 'bg-[#00C3FF] text-black shadow-[0_0_12px_#00C3FF]' : 'hover:bg-[#00C3FF] hover:text-black hover:shadow-[0_0_10px_#00C3FF]' }}">
                     <span>Jurusan</span>
                </a>
            </li>

            <li>
                <a href="{{ route('kelas.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all duration-300
                   {{ str_contains($active, 'kelas') ? 'bg-[#00C3FF] text-black shadow-[0_0_12px_#00C3FF]' : 'hover:bg-[#00C3FF] hover:text-black hover:shadow-[0_0_10px_#00C3FF]' }}">
                     <span>Kelas</span>
                </a>
            </li>

            <li>
                <a href="{{ route('siswa.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all duration-300
                   {{ str_contains($active, 'siswa') ? 'bg-[#00C3FF] text-black shadow-[0_0_12px_#00C3FF]' : 'hover:bg-[#00C3FF] hover:text-black hover:shadow-[0_0_10px_#00C3FF]' }}">
                     <span>Siswa</span>
                </a>
            </li>

            <li>
                <a href="{{ route('user.index') }}"
                   class="flex items-center gap-3 px-3 py-2 rounded-lg font-medium transition-all duration-300
                   {{ str_contains($active, 'user') ? 'bg-[#00C3FF] text-black shadow-[0_0_12px_#00C3FF]' : 'hover:bg-[#00C3FF] hover:text-black hover:shadow-[0_0_10px_#00C3FF]' }}">
                     <span>User</span>
                </a>
            </li>

        </ul>
    </div>

    <form action="{{ route('logout') }}" method="POST" class="mt-6">
        @csrf
        <button class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-red-600 hover:bg-red-700 rounded-lg font-semibold transition-all duration-300">
         Logout
        </button>
    </form>

</div>
