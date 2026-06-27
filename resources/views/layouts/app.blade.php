<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Montara V2.0 - Portal Goverment</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        
        /* CUSTOM NAVBAR HITAM PEKAT */
        .navbar-custom { 
            background-color: #000000 !important; /* Warna Hitam Solid */
            border-bottom: 3px solid #eab308; /* Aksen garis kuning/emas di bawah navbar */
        }
        .navbar-custom .nav-link { 
            color: #d1d5db !important; 
            font-weight: 500; 
            transition: 0.3s;
        }
        .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { 
            color: #ffffff !important; 
            text-shadow: 0 0 10px rgba(255,255,255,0.3);
        }
        .navbar-brand { 
            font-weight: 800; 
            letter-spacing: 1px; 
            color: #ffffff !important; 
        }
        
        /* Memperhalus tampilan notifikasi */
        .alert { border-radius: 8px; }
    </style>
</head>
<body>

    <!-- NAVBAR UTAMA -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom shadow-lg sticky-top py-3">
        <div class="container-fluid px-4">
            
            <a class="navbar-brand" href="{{ route('dashboard') }}">
                <i class="fa-solid fa-building-shield me-2 text-warning"></i>MONTARA V2.0
            </a>
            
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fa-solid fa-chart-pie me-1"></i> Overview
                        </a>
                    </li>
                    
                    @auth
                    <!-- Menu Kepegawaian -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('pegawai.*') || request()->routeIs('absensi.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-users-gear me-1"></i> Kepegawaian
                        </a>
                        <ul class="dropdown-menu shadow border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="{{ route('pegawai.index') }}"><i class="fa-solid fa-user-tie me-2 text-secondary"></i>Data Pegawai</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('absensi.index') }}"><i class="fa-solid fa-clock-history me-2 text-secondary"></i>Absensi</a></li>
                        </ul>
                    </li>
                    
                    <!-- Menu Layanan Sipil -->
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('ktp.*') || request()->routeIs('kk.*') || request()->routeIs('nikah.*') || request()->routeIs('anak.*') || request()->routeIs('nama.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="fa-solid fa-folder-open me-1"></i> Layanan Sipil
                        </a>
                        <ul class="dropdown-menu shadow border-0 mt-2">
                            <li><a class="dropdown-item py-2" href="{{ route('ktp.index') }}"><i class="fa-solid fa-id-card me-2 text-primary"></i>Layanan KTP</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('kk.index') }}"><i class="fa-solid fa-file-lines me-2 text-success"></i>Kartu Keluarga</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('nikah.index') }}"><i class="fa-solid fa-ring me-2 text-warning"></i>Akta Nikah</a></li>
                            <li><a class="dropdown-item py-2" href="{{ route('anak.index') }}"><i class="fa-solid fa-baby me-2 text-info"></i>Pendataan Anak</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item py-2" href="{{ route('nama.index') }}"><i class="fa-solid fa-pen-to-square me-2 text-danger"></i>Perubahan Nama</a></li>
                        </ul>
                    </li>
                    
                    <!-- Menu Partai -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('partai.index') ? 'active' : '' }}" href="{{ route('partai.index') }}">
                            <i class="fa-solid fa-check-to-slot me-1"></i> Partai Politik
                        </a>
                    </li>
                    
                    <!-- Menu Export Data -->
                    <li class="nav-item ms-lg-2">
                        <a class="nav-link text-warning fw-bold {{ request()->routeIs('export.index') ? 'active' : '' }}" href="{{ route('export.index') }}">
                            <i class="fa-solid fa-file-excel me-1"></i> Export Data
                        </a>
                    </li>
                    @endauth
                </ul>
                
                <div class="d-flex align-items-center mt-3 mt-lg-0">
                    @auth
                        <div class="dropdown">
                            <button class="btn btn-outline-light border-secondary dropdown-toggle rounded-pill px-3" type="button" data-bs-toggle="dropdown">
                                <i class="fa-solid fa-circle-user text-success me-1"></i> 
                                {{ auth()->user()->nama_lengkap ?? 'Admin' }} 
                                <span class="badge bg-secondary ms-1">{{ auth()->user()->role ?? 'Admin' }}</span>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-3">
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger fw-bold py-2"><i class="fa-solid fa-right-from-bracket me-2"></i>Keluar Sesi</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-warning text-dark fw-bold rounded-pill px-4 shadow-sm"><i class="fa-solid fa-right-to-bracket me-1"></i> Login Portal</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- AREA KONTEN UTAMA -->
    <main class="container-fluid py-4 px-lg-4">
        
        <!-- Flash Message Success -->
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 border-start border-5 border-success" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <strong>Berhasil!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Flash Message Error -->
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 border-start border-5 border-danger" role="alert">
                <i class="fa-solid fa-triangle-exclamation me-2"></i> <strong>Gagal!</strong> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Validasi Error Form -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 border-start border-5 border-danger" role="alert">
                <p class="fw-bold mb-1"><i class="fa-solid fa-triangle-exclamation me-2"></i> Peringatan Sistem:</p>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <!-- Injeksi Tampilan Masing-Masing Halaman -->
        @yield('content')
        
    </main>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>