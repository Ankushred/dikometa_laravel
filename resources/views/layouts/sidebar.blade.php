<div class="border-end bg-dark" id="sidebar-wrapper">
    <div class="sidebar-heading border-bottom bg-info text-white">
        <i class="fas fa-university me-2"></i> DIKOMETA
    </div>
    
    <div class="list-group list-group-flush">
        
        {{-- ================= ADMIN MENU ================= --}}
        @if(session('role') == 'admin')
            <div class="sidebar-heading bg-secondary text-white py-2 opacity-75" style="font-size: 0.75rem; letter-spacing: 1px;">MENU ADMIN</div>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ request()->routeIs('dashboard') ? 'active' : '' }}" 
               href="{{ route('dashboard') }}">
                <i class="fas fa-home me-2"></i> Beranda
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ request()->routeIs('admin.approval') ? 'active' : '' }}" 
               href="{{ route('admin.approval') }}">
                <i class="fas fa-check-double me-2"></i> Approval
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ (request()->routeIs('laporan.index') && request('kategori') == 'simpanan') ? 'active' : '' }}" 
               href="{{ route('laporan.index', ['kategori' => 'simpanan']) }}">
                <i class="fas fa-wallet me-2"></i> Simpanan
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ (request()->routeIs('laporan.index') && request('kategori') == 'pinjaman') ? 'active' : '' }}" 
               href="{{ route('laporan.index', ['kategori' => 'pinjaman']) }}">
                <i class="fas fa-hand-holding-usd me-2"></i> Pinjaman
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ (request()->routeIs('laporan.index') && !request('kategori')) ? 'active' : '' }}" 
               href="{{ route('laporan.index') }}">
                <i class="fas fa-file-alt me-2"></i> Laporan Lengkap
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ request()->routeIs('anggota.*') ? 'active' : '' }}" 
               href="{{ route('anggota.index') }}">
                <i class="fas fa-database me-2"></i> Master Data
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ request()->routeIs('users.index') ? 'active' : '' }}" 
                href="{{ route('users.index') }}">
                <i class="fas fa-user-shield me-2"></i> Data Pengguna
            </a>

            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ request()->routeIs('setting.index') ? 'active' : '' }}"
                href="{{ route('setting.index') }}">
                <i class="fas fa-cogs me-2"></i> Setting
            </a>
        @endif


        {{-- ================= MEMBER MENU ================= --}}
        @if(session('role') == 'member')
            <div class="sidebar-heading bg-secondary text-white py-2 opacity-75" style="font-size: 0.75rem; letter-spacing: 1px;">MENU ANGGOTA</div>
            
            <a class="list-group-item list-group-item-action list-group-item-dark p-3 {{ request()->routeIs('member.panel') ? 'active' : '' }}" 
               href="{{ route('member.panel') }}">
                <i class="fas fa-wallet me-2"></i> Panel Saya
            </a>
        @endif


        {{-- ================= LOGOUT ================= --}}
        <a class="list-group-item list-group-item-action list-group-item-dark p-3 text-danger" 
           href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
            <i class="fas fa-sign-out-alt me-2"></i> Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>

    </div>
</div>