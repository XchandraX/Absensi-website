<nav x-data="{ menuOpen: false }" class="bg-white shadow-md relative">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="text-xl font-bold text-indigo-600">AbsensiApp</a>
                </div>

                {{-- Menu Desktop --}}
                <div class="hidden sm:ml-6 sm:flex sm:space-x-8">
                    @auth
                        <a href="/dashboard"
                            class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">Dashboard</a>
                        
                        @if (Auth::user()->role == 'admin')
                            {{-- ===== DROPDOWN MANAJEMEN ABSENSI (Dekstop) ===== --}}
                            <div x-data="{ open: false }" @click.away="open = false" class="relative inline-flex items-center">
                                <button @click="open = !open" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out">
                                    <span>Manajemen Absensi</span>
                                    <svg class="w-4 h-4 ml-1 transform transition-transform duration-200" :class="{ 'rotate-180': open, 'rotate-0': !open }" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                                <div x-show="open" x-transition class="absolute z-10 mt-2 w-48 bg-white rounded-md shadow-lg top-full origin-top-left -left-2">
                                    <div class="py-1">
                                        <a href="{{ route('absensi.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Daftar Riwayat</a>
                                        <a href="{{ route('absensi.persetujuan') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Persetujuan</a>
                                        <a href="{{ route('absensi.laporan') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Rekap Laporan</a>
                                    </div>
                                </div>
                            </div>

                            {{-- ===== DROPDOWN MANAJEMEN DATA (Dekstop) ===== --}}
                            <div x-data="{ open: false }" @click.away="open = false" class="relative inline-flex items-center">
                                <button @click="open = !open" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out">
                                    <span>Manajemen Data</span>
                                    <svg class="w-4 h-4 ml-1 transform transition-transform duration-200" :class="{ 'rotate-180': open, 'rotate-0': !open }" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                                <div x-show="open" x-transition class="absolute z-10 mt-2 w-56 bg-white rounded-md shadow-lg top-full origin-top-left -left-2">
                                    <div class="py-1">
                                        <a href="{{ route('siswa.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Kelola Siswa</a>
                                        <a href="{{ route('alumni.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Data Alumni</a>
                                        <div class="border-t my-1"></div>
                                        <a href="{{ route('kelas.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Manajemen Kelas</a>
                                        <a href="{{ route('jurusan.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Manajemen Jurusan</a>
                                        <a href="{{ route('semester.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Manajemen Semester</a>
                                    </div>
                                </div>
                            </div>
                            
                            {{-- ===== DROPDOWN PENGATURAN (Dekstop) ===== --}}
                            <div x-data="{ open: false }" @click.away="open = false" class="relative inline-flex items-center">
                                <button @click="open = !open" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300 transition duration-150 ease-in-out">
                                    <span>Pengaturan</span>
                                    <svg class="w-4 h-4 ml-1 transform transition-transform duration-200" :class="{ 'rotate-180': open, 'rotate-0': !open }" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                </button>
                                <div x-show="open" x-transition class="absolute z-10 mt-2 w-48 bg-white rounded-md shadow-lg top-full origin-top-left -left-2">
                                    <div class="py-1">
                                        <a href="{{ route('pengaturan.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Pengaturan Aplikasi</a>
                                        <a href="{{ route('bulk.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Aksi Massal</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            {{-- Menu untuk Siswa (Desktop) --}}
                            <a href="{{ route('absensi.index') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">Riwayat Absensi</a>
                            <a href="{{ route('laporan.pribadi') }}" class="inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:border-gray-300 hover:text-gray-700">Laporan Kinerja</a>
                        @endif
                    @endauth
                </div>
            </div>

            {{-- Menu Kanan: Profil & Logout (Desktop) --}}
            <div class="hidden sm:ml-6 sm:flex sm:items-center">
                @guest
                    <a href="/" class="mr-4 text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150 ease-in-out">Home</a>
                    <a href="{{ route('login') }}" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150 ease-in-out">Log in</a>
                    <a href="{{ route('register') }}" class="ml-4 text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150 ease-in-out">Register</a>
                @else
                    {{-- Avatar dan Nama Pengguna --}}
                    <div class="flex items-center space-x-2">
                        @if (Auth::user()->profile_photo_path)
                            @if (\Illuminate\Support\Str::startsWith(Auth::user()->profile_photo_path, 'images/avatars'))
                                <img src="{{ asset(Auth::user()->profile_photo_path) }}" alt="Foto Profil" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                            @else
                                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="Foto Profil" class="w-8 h-8 rounded-full object-cover border border-gray-200">
                            @endif
                        @else
                            {{-- Placeholder jika tidak ada foto --}}
                            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-medium text-gray-600">
                                {{ substr(Auth::user()->display_name ?? Auth::user()->name, 0, 1) }}
                            </div>
                        @endif
                        
                        <div class="ml-1">
                            <a href="{{ route('profil.edit') }}" class="text-sm font-medium text-gray-700 hover:text-gray-900 transition duration-150 ease-in-out">{{ Auth::user()->display_name ?? Auth::user()->name }}</a>
                        </div>
                    </div>
                    
                    {{-- Tombol Logout --}}
                    <form method="POST" action="{{ route('logout') }}" class="ml-4">
                        @csrf
                        <button type="submit" class="text-sm font-medium text-gray-500 hover:text-gray-700 transition duration-150 ease-in-out">Log Out</button>
                    </form>
                @endguest
            </div>
            
            {{-- Tombol Hamburger (Mobile) --}}
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="menuOpen = ! menuOpen" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        {{-- Icon Hamburger --}}
                        <path :class="{ 'hidden': menuOpen, 'inline-flex': !menuOpen }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        {{-- Icon Close --}}
                        <path :class="{ 'hidden': !menuOpen, 'inline-flex': menuOpen }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Menu Mobile (sm:hidden) --}}
    {{-- Menggunakan x-show="menuOpen" untuk mengontrol tampil/sembunyi --}}
    <div x-show="menuOpen" 
        x-transition:enter="duration-200 ease-out" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" 
        x-transition:leave="duration-100 ease-in" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" 
        class="sm:hidden absolute w-full bg-white shadow-lg z-20 origin-top">
        <div class="pt-2 pb-3 space-y-1">
            @auth
                {{-- Info User Mobile --}}
                <div class="border-b border-gray-200 pb-3 mb-2 px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->display_name ?? Auth::user()->name }}</div>
                    <div class="text-sm font-medium text-gray-500">{{ Auth::user()->email }}</div>
                </div>

                <a href="{{ route('profil.edit') }}" class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Profil Saya</a>
                <a href="/dashboard" class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Dashboard</a>
                
                @if (Auth::user()->role == 'admin')
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <div class="block pl-3 pr-4 py-2 text-xs font-semibold text-gray-400">Manajemen Absensi</div>
                        <a href="{{ route('absensi.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Daftar Riwayat</a>
                        <a href="{{ route('absensi.persetujuan') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Persetujuan</a>
                        <a href="{{ route('absensi.laporan') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Rekap Laporan</a>
                    </div>
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <div class="block pl-3 pr-4 py-2 text-xs font-semibold text-gray-400">Manajemen Data</div>
                        <a href="{{ route('siswa.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Kelola Siswa</a>
                        <a href="{{ route('alumni.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Data Alumni</a>
                        <a href="{{ route('kelas.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Manajemen Kelas</a>
                        <a href="{{ route('jurusan.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Manajemen Jurusan</a>
                        <a href="{{ route('semester.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Manajemen Semester</a>
                    </div>
                    <div class="border-t border-gray-200 pt-2 mt-2">
                        <div class="block pl-3 pr-4 py-2 text-xs font-semibold text-gray-400">Pengaturan</div>
                        <a href="{{ route('pengaturan.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Pengaturan Aplikasi</a>
                        <a href="{{ route('bulk.index') }}" class="block pl-6 pr-4 py-2 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Aksi Massal</a>
                    </div>
                @else
                    {{-- Menu Siswa Mobile --}}
                    <a href="{{ route('absensi.index') }}"
                        class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition duration-150 ease-in-out">Riwayat
                        Absensi</a>
                    <a href="{{ route('laporan.pribadi') }}"
                        class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition duration-150 ease-in-out">Laporan
                        Kinerja</a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-200 pt-3 mt-3">
                    @csrf
                    <button type="submit"
                        class="w-full text-left block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 hover:text-gray-800 transition duration-150 ease-in-out">Log
                        Out</button>
                </form>
            @else
                {{-- Menu Guest Mobile --}}
                <a href="/"
                    class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Home</a>
                <a href="{{ route('login') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Log
                    in</a>
                <a href="{{ route('register') }}"
                    class="block pl-3 pr-4 py-2 border-l-4 border-transparent text-base font-medium text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition duration-150 ease-in-out">Register</a>
            @endauth
        </div>
    </div>
    <script src="//unpkg.com/alpinejs" defer></script>
</nav>