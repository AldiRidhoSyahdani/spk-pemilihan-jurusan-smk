<div class="d-flex flex-column nav-pills mt-2">
    @if(session('role') === 'admin')
        <div class="text-uppercase text-muted fs-7 px-3 mb-2 font-weight-bold" style="font-size: 0.75rem;">Menu Utama</div>
        <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('admin.profil') }}" class="sidebar-link {{ request()->routeIs('admin.profil') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Kelola Profil
        </a>
        
        <div class="text-uppercase text-muted fs-7 px-3 mt-3 mb-2 font-weight-bold" style="font-size: 0.75rem;">Master Data</div>
        <a href="{{ route('guru.index') }}" class="sidebar-link {{ request()->is('admin/guru*') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i> Data Guru
        </a>
        <a href="{{ route('siswa.index') }}" class="sidebar-link {{ request()->is('admin/siswa*') ? 'active' : '' }}">
            <i class="bi bi-person-fill"></i> Data Siswa
        </a>
        <a href="{{ route('sekolah.index') }}" class="sidebar-link {{ request()->is('admin/sekolah*') ? 'active' : '' }}">
            <i class="bi bi-building"></i> Data Sekolah
        </a>
        <a href="{{ route('jurusan.index') }}" class="sidebar-link {{ request()->is('admin/jurusan*') ? 'active' : '' }}">
            <i class="bi bi-mortarboard"></i> Data Jurusan
        </a>
        <a href="{{ route('kriteria.index') }}" class="sidebar-link {{ request()->is('admin/kriteria*') ? 'active' : '' }}">
            <i class="bi bi-list-task"></i> Data Kriteria
        </a>
        
        <div class="text-uppercase text-muted fs-7 px-3 mt-3 mb-2 font-weight-bold" style="font-size: 0.75rem;">Metode AHP</div>
        <a href="{{ route('admin.ahp.index') }}" class="sidebar-link {{ request()->routeIs('admin.ahp.index') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-steps"></i> Perbandingan AHP
        </a>
        <a href="{{ route('admin.ahp.bobot') }}" class="sidebar-link {{ request()->routeIs('admin.ahp.bobot') ? 'active' : '' }}">
            <i class="bi bi-award-fill"></i> Bobot Kriteria
        </a>
        
        <div class="text-uppercase text-muted fs-7 px-3 mt-3 mb-2 font-weight-bold" style="font-size: 0.75rem;">Metode SAW</div>
        <a href="{{ route('admin.nilai.index') }}" class="sidebar-link {{ request()->is('admin/nilai*') ? 'active' : '' }}">
            <i class="bi bi-pencil-square"></i> Nilai Siswa
        </a>
        <a href="{{ route('admin.saw.hasil') }}" class="sidebar-link {{ request()->routeIs('admin.saw.hasil') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> Hasil Rekomendasi
        </a>

    @elseif(session('role') === 'guru')
        <div class="text-uppercase text-muted fs-7 px-3 mb-2 font-weight-bold" style="font-size: 0.75rem;">Guru Panel</div>
        <a href="{{ route('guru.dashboard') }}" class="sidebar-link {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('guru.siswa') }}" class="sidebar-link {{ request()->routeIs('guru.siswa') ? 'active' : '' }}">
            <i class="bi bi-person-workspace"></i> Siswa Bimbingan
        </a>
        <a href="{{ route('guru.rekomendasi') }}" class="sidebar-link {{ request()->routeIs('guru.rekomendasi') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph"></i> Hasil Rekomendasi
        </a>
        <a href="{{ route('guru.profil') }}" class="sidebar-link {{ request()->routeIs('guru.profil') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Kelola Profil
        </a>

    @elseif(session('role') === 'siswa')
        <div class="text-uppercase text-muted fs-7 px-3 mb-2 font-weight-bold" style="font-size: 0.75rem;">Siswa Panel</div>
        <a href="{{ route('siswa.dashboard') }}" class="sidebar-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i> Dashboard
        </a>
        <a href="{{ route('siswa.kuesioner') }}" class="sidebar-link {{ request()->routeIs('siswa.kuesioner') ? 'active' : '' }}">
            <i class="bi bi-card-checklist"></i> Kuesioner Minat & Lingkungan
        </a>
        <a href="{{ route('siswa.rekomendasi') }}" class="sidebar-link {{ request()->routeIs('siswa.rekomendasi') ? 'active' : '' }}">
            <i class="bi bi-bookmark-star-fill"></i> Hasil Rekomendasi
        </a>
        <a href="{{ route('siswa.profil') }}" class="sidebar-link {{ request()->routeIs('siswa.profil') ? 'active' : '' }}">
            <i class="bi bi-person-gear"></i> Kelola Profil
        </a>
    @endif
</div>