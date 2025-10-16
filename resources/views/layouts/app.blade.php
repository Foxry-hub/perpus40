<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan SMK 40')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    
    <style>
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 260px;
            background: linear-gradient(180deg, #2563eb 0%, #1e3a8a 100%);
            color: white;
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar .navbar-brand {
            color: white;
            padding: 1.75rem 1.25rem;
            font-size: 1.5rem;
            font-weight: 700;
            text-align: center;
            display: block;
            text-decoration: none;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            background: rgba(0,0,0,0.1);
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.85);
            padding: 0.9rem 1.25rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.15);
            border-left-color: white;
            padding-left: 1.5rem;
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border-left-color: #60a5fa;
            font-weight: 600;
        }

        .sidebar .nav-link i {
            width: 20px;
            text-align: center;
        }

        .content {
            flex: 1;
            background: #f9fafb;
        }

        .logout-btn {
            background: rgba(239, 68, 68, 0.9);
            border: none;
            width: 100%;
            text-align: left;
            padding: 0.9rem 1.25rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 12px;
            transition: all 0.3s ease;
            font-weight: 500;
            border-left: 3px solid transparent;
        }

        .logout-btn:hover {
            background: rgba(239, 68, 68, 1);
            border-left-color: white;
            padding-left: 1.5rem;
        }

        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.15);
            margin: 1rem 0;
        }

        .notification-bell {
            position: fixed;
            top: 25px;
            right: 35px;
            z-index: 999;
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.4);
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .notification-bell:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(37, 99, 235, 0.6);
            color: white;
        }

        .notification-bell .badge {
            position: absolute;
            top: -3px;
            right: -3px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            border: 2px solid white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .user-profile-section {
            padding: 1.5rem 1.25rem;
            text-align: center;
            background: rgba(0,0,0,0.1);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .user-avatar {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            border: 3px solid rgba(255,255,255,0.3);
            object-fit: cover;
            margin-bottom: 0.75rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .user-name {
            color: white;
            font-weight: 700;
            font-size: 1.05rem;
            margin-bottom: 0.25rem;
        }

        .user-role {
            color: rgba(255,255,255,0.7);
            font-size: 0.875rem;
            font-weight: 500;
        }

        footer {
            background: white;
            border-top: 1px solid #e5e7eb;
            padding: 1.5rem 0;
            margin-top: auto;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -260px;
                height: 100%;
                z-index: 1000;
            }

            .sidebar.active {
                left: 0;
            }

            .content {
                margin-left: 0;
            }

            .notification-bell {
                top: 15px;
                right: 15px;
                width: 45px;
                height: 45px;
                font-size: 16px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="wrapper">
        <!-- Notification Bell (Top Right) -->
        @auth
        <a href="{{ route('notifications.index') }}" class="notification-bell" title="Notifikasi">
            <i class="fas fa-bell"></i>
            @if(Auth::user()->unreadNotificationsCount() > 0)
                <span class="badge">{{ Auth::user()->unreadNotificationsCount() }}</span>
            @endif
        </a>
        @endauth

        <!-- Sidebar -->
        <nav class="sidebar">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-book-reader me-2"></i>
                Perpus SMK 40
            </a>
            
            <div class="divider"></div>

            <!-- User Profile Section -->
            @auth
            <div class="user-profile-section">
                <img src="{{ Auth::user()->profile && Auth::user()->profile->avatar ? asset('storage/' . Auth::user()->profile->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) . '&size=180&background=2563eb&color=fff&bold=true' }}" 
                     alt="Avatar" 
                     class="user-avatar">
                <div class="user-name">{{ Auth::user()->name }}</div>
                <div class="user-role">
                    <i class="fas fa-circle me-1" style="font-size: 0.5rem;"></i>
                    {{ ucfirst(Auth::user()->role) }}
                </div>
            </div>
            @endauth

            <ul class="nav flex-column">
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt"></i>
                            Dashboard
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('profile.edit') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                            <i class="fas fa-user-edit"></i>
                            Edit Profil
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('buku.index') ? 'active' : '' }}" href="{{ route('buku.index') }}">
                            <i class="fas fa-book"></i>
                            Katalog Buku
                        </a>
                    </li>

                    @if(Auth::user()->role == 'peminjam')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('peminjaman.saya') ? 'active' : '' }}" href="{{ route('peminjaman.saya') }}">
                                <i class="fas fa-history"></i>
                                Riwayat Peminjaman
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.index') }}">
                                <i class="fas fa-exclamation-triangle"></i>
                                Denda
                                @php
                                    $unpaidCount = \App\Models\Fine::where('user_id', Auth::id())->unpaid()->count();
                                @endphp
                                @if($unpaidCount > 0)
                                    <span class="badge bg-danger ms-1">{{ $unpaidCount }}</span>
                                @endif
                            </a>
                        </li>
                    @endif

                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'petugas')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('fines.*') ? 'active' : '' }}" href="{{ route('fines.index') }}">
                                <i class="fas fa-exclamation-triangle"></i>
                                Kelola Denda
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('peminjaman.pending') ? 'active' : '' }}" href="{{ route('peminjaman.pending') }}">
                                <i class="fas fa-clipboard-list"></i>
                                Permintaan Peminjaman
                            </a>
                        </li>
                    @endif

                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('peminjaman.riwayat') ? 'active' : '' }}" href="{{ route('peminjaman.riwayat') }}">
                                <i class="fas fa-history"></i>
                                Riwayat Pinjam
                            </a>
                        </li>
                    @endif

                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'petugas')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                                <i class="fas fa-file-alt"></i>
                                Laporan Peminjaman
                            </a>
                        </li>
                    @endif

                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('peminjaman.create') ? 'active' : '' }}" href="{{ route('peminjaman.create') }}">
                                <i class="fas fa-cog"></i>
                                Manajemen Buku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('categories.*') ? 'active' : '' }}" href="{{ route('categories.index') }}">
                                <i class="fas fa-folder"></i>
                                Kategori Buku
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('admin.user-profiles.*') ? 'active' : '' }}" href="{{ route('admin.user-profiles.index') }}">
                                <i class="fas fa-users"></i>
                                Riwayat Akun
                            </a>
                        </li>
                    @endif

                    <div class="divider"></div>

                    <li class="nav-item mt-auto">
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i>
                                Logout
                            </button>
                        </form>
                    </li>
                @else
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">
                            <i class="fas fa-sign-in-alt"></i>
                            Login
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('register') }}">
                            <i class="fas fa-user-plus"></i>
                            Register
                        </a>
                    </li>
                @endauth
            </ul>
        </nav>

        <!-- Content -->
        <div class="content">
            <main class="py-4 px-4">
                @yield('content')
            </main>

            <footer class="footer mt-auto py-3 bg-light text-center">
                <div class="container">
                    <span class="text-muted">&copy; {{ date('Y') }} Perpustakaan SMK 40. All Rights Reserved.</span>
                </div>
            </footer>
        </div>
    </div>

    {{-- Fine Alert Modal --}}
    @auth
    @if(Auth::user()->role === 'peminjam')
    @php
        $unpaidFines = \App\Models\Fine::with(['loan.book'])
            ->where('user_id', Auth::id())
            ->unpaid()
            ->get();
    @endphp
    @if($unpaidFines->count() > 0)
    <div class="modal fade" id="fineAlertModal" tabindex="-1" aria-labelledby="fineAlertModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-danger">
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="fineAlertModalLabel">
                        <i class="fas fa-exclamation-triangle me-2"></i>Peringatan Denda!
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <strong>Anda memiliki {{ $unpaidFines->count() }} denda yang belum dibayar!</strong>
                    </div>
                    
                    <p class="mb-3">Detail denda:</p>
                    
                    <div class="list-group mb-3">
                        @foreach($unpaidFines as $fine)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $fine->loan->book->title }}</h6>
                                    <small class="text-muted">
                                        Terlambat {{ $fine->days_late }} hari
                                    </small>
                                </div>
                                <span class="badge bg-danger rounded-pill">
                                    Rp {{ number_format($fine->amount, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    
                    <div class="alert alert-info mb-0">
                        <strong>Total Denda: Rp {{ number_format($unpaidFines->sum('amount'), 0, ',', '.') }}</strong>
                        <p class="mb-0 mt-2 small">Silakan segera melakukan pembayaran denda ke petugas perpustakaan.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="{{ route('fines.index') }}" class="btn btn-danger">
                        <i class="fas fa-list me-1"></i>Lihat Detail Denda
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <script>
        // Auto show modal on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Check if modal was already shown in this session
            if (!sessionStorage.getItem('fineAlertShown')) {
                var fineModal = new bootstrap.Modal(document.getElementById('fineAlertModal'));
                fineModal.show();
                sessionStorage.setItem('fineAlertShown', 'true');
            }
        });
    </script>
    @endif
    @endif
    @endauth

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>