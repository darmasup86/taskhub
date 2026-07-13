<nav class="bg-slate-900 w-64 min-h-screen flex flex-col text-white flex-shrink-0 hidden md:flex shadow-xl">
    <div class="p-6 text-xl font-bold border-b border-slate-800 flex items-center gap-2">
        <span>📊</span> Kinerja PPPK
    </div>
<div class="text-xs text-yellow-300 px-6">
    Role Anda: {{ auth()->user()->role }}
</div>
    <div class="flex-1 p-4 space-y-2">
        @php
            $dashRoute = match(auth()->user()->role) {
                'super_admin'       => 'superadmin.dashboard',
                'admin_kepegawaian' => 'admin.dashboard',
                'katimker'          => 'katimker.dashboard',
                default             => 'pegawai.dashboard',
            };
        @endphp

        <a href="{{ route($dashRoute) }}" class="flex items-center px-4 py-2 rounded {{ request()->routeIs($dashRoute) ? 'bg-slate-700' : 'hover:bg-slate-800' }}">
            🏠 Dashboard Utama
        </a>

        @if(auth()->user()->role == 'admin_kepegawaian')
            <a href="#" class="flex items-center px-4 py-2 rounded hover:bg-slate-800">👥 Data Pegawai</a>
        @endif

        @if(auth()->user()->role == 'katimker')
            <a href="{{ route('katimker.dashboard') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-800">✅ Verifikasi SKP</a>
        @endif

        @if(auth()->user()->role == 'pegawai')
        <!-- MENU: Target SKP -->
            <a href="{{ route('skp.target.index') }}" class="flex items-center px-4 py-2 rounded {{ request()->routeIs('skp.target.*') ? 'bg-slate-700' : 'hover:bg-slate-800' }}">
                📝 Target SKP
            </a>
            <!-- MENU BARU: Input Target SKP -->
            <a href="{{ route('skp.target.create') }}" class="flex items-center px-4 py-2 rounded {{ request()->routeIs('skp.target.create') ? 'bg-slate-700' : 'hover:bg-slate-800' }}">
                📝 Input Target SKP
            </a>

            <!-- Menu Lama: Unggah Laporan -->
            <a href="{{ route('pegawai.dashboard') }}" class="flex items-center px-4 py-2 rounded {{ request()->routeIs('pegawai.dashboard') ? 'bg-slate-700' : 'hover:bg-slate-800' }}">
                📄 Unggah Laporan
            </a>
        @endif
@if(Auth::user()->role === 'katimker')
    <a href="{{ route('katimker.laporan.index') }}"
       class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('katimker.laporan.*') ? 'bg-blue-50 text-blue-600 font-bold' : 'text-gray-600 hover:bg-gray-50' }}">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
        </svg>
        <span>Monitoring Tim Kerja</span>
    </a>
@endif
        <hr class="border-slate-800 my-4">

        <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 rounded hover:bg-slate-800">⚙️ Profil</a>
    </div>

    <div class="p-4 border-t border-slate-800">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="w-full text-left px-4 py-2 rounded text-red-400 hover:bg-red-900/30 transition">
                🚪 Logout
            </button>
        </form>
    </div>
</nav>
