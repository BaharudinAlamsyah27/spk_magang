<div class="sidebar-wrapper" data-simplebar="true">
    
    <div class="sidebar-header d-flex align-items-center justify-content-between px-3" style="background-color: #0f172a; border-bottom: 1px solid rgba(255,255,255,0.1); height: 70px;">
        
        <div class="d-flex align-items-center gap-2">
            <div class="logo-box bg-white rounded-circle d-flex align-items-center justify-content-center p-0" style="width: 40px; height: 40px; overflow: hidden;">
                <img src="{{ asset('assets/images/logo-brebes.png') }}" alt="Logo" 
                     style="width: 100%; height: 100%; object-fit: contain; filter: none !important; -webkit-filter: none !important;">
            </div>
            
            <div class="title-box">
                <h4 class="logo-text text-white mb-0" style="font-size: 15px; font-weight: bold; line-height: 1.2;">
                    SPK<br>MAGANG
                </h4>
            </div>
        </div>

        <div class="toggle-icon text-white ms-auto" style="cursor: pointer;">
            <i class='bx bx-arrow-to-left fs-4'></i>
        </div>
    </div>


    <div class="admin-profile-section text-center mt-5 pt-4 pb-3 border-bottom mx-3 rounded" style="background-color: rgba(255,255,255,0.05);">
        <div class="mb-2">
            <img src="{{ asset('assets/images/admin-photo.jpg') }}" class="rounded-circle p-1 border border-white bg-white" width="80" height="80" alt="Foto Admin" style="object-fit: cover; box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
        </div>
        
        <div class="mt-3">
            <h6 class="mb-1 text-white font-weight-bold" style="font-size: 15px; letter-spacing: 0.5px;">{{ Auth::user()->name ?? 'User Dinkominfotik' }}</h6>
            <p class="mb-0 text-white-50" style="font-size: 12px;">
                @if(Auth::user()->role == 'admin')
                    Administrator Sistem
                @else
                    Pembimbing Lapangan / Mentor
                @endif
            </p>
        </div>
        
        <div class="d-flex justify-content-center gap-2 mt-4">
            <a href="{{ route('profile.edit') }}" class="btn btn-light text-primary" title="Ganti Password" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px;">
                <i class="bx bx-key fs-5"></i>
            </a>
            <a href="{{ route('logout') }}" class="btn btn-light text-danger" title="Logout" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; border-radius: 10px;"
               onclick="event.preventDefault(); document.getElementById('logout-form-sidebar').submit();">
                <i class="bx bx-log-out-circle fs-5"></i>
            </a>
        </div>
        <form id="logout-form-sidebar" action="{{ route('logout') }}" method="POST" class="d-none">
            @csrf
        </form>
    </div>


    <ul class="metismenu mt-4" id="menu">
        <li>
            <a href="{{ route('dashboard') }}">
                <div class="parent-icon"><i class='bx bx-home-alt'></i></div>
                <div class="menu-title">Dashboard</div>
            </a>
        </li>

        @if(Auth::user()->role == 'admin')
            <li class="menu-label">Data Master</li>
            <li>
                <a href="{{ route('interns.index') }}">
                    <div class="parent-icon"><i class='bx bx-user'></i></div>
                    <div class="menu-title">Data Peserta</div>
                </a>
            </li>
        @endif

        <li class="menu-label">SPK (SAW + ROC)</li>
        
        @if(Auth::user()->role == 'admin')
            <li>
                <a href="{{ route('criterias.index') }}">
                    <div class="parent-icon"><i class='bx bx-slider-alt'></i></div>
                    <div class="menu-title">Kriteria & Bobot</div>
                </a>
            </li>
        @endif

        @if(Auth::user()->role == 'mentor')
            <li>
                <a href="{{ route('evaluations.index') }}">
                    <div class="parent-icon"><i class='bx bx-edit'></i></div>
                    <div class="menu-title">Penilaian Kinerja</div>
                </a>
            </li>
        @endif

        <li>
            <a href="{{ route('rankings.index') }}">
                <div class="parent-icon"><i class='bx bx-trophy'></i></div>
                <div class="menu-title">Hasil Perankingan</div>
            </a>
        </li>
    </ul>
</div>