<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan SMK 40')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    
    <style>
        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transition: all 0.3s ease;
        }

        .sidebar .navbar-brand {
            color: white;
            padding: 1.5rem 1rem;
            font-size: 1.5rem;
            text-align: center;
            display: block;
            text-decoration: none;
        }

        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.8rem 1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link:hover {
            color: white;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(5px);
        }

        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .content {
            flex: 1;
            background: #f8f9fa;
        }

        .logout-btn {
            background: rgba(220, 53, 69, 0.8);
            border: none;
            width: 100%;
            text-align: left;
            padding: 0.8rem 1rem;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
        }

        .logout-btn:hover {
            background: rgba(220, 53, 69, 1);
        }

        .divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 1rem 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                left: -250px;
                height: 100%;
                z-index: 1000;
            }

            .sidebar.active {
                left: 0;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <nav class="sidebar">
            <a class="navbar-brand" href="{{ url('/') }}">
                <i class="fas fa-book-reader me-2"></i>
                Perpus SMK 40
            </a>
            
            <div class="divider"></div>

            <ul class="nav flex-column">
                @auth
                    @if(Auth::user()->role == 'peminjam')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="fas fa-home"></i>
                                Dashboard
                            </a>
                        </li>
                    @endif
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('buku.index') ? 'active' : '' }}" href="{{ route('buku.index') }}">
                            <i class="fas fa-book"></i>
                            Katalog Buku
                        </a>
                    </li>

                    @if(Auth::user()->role == 'admin' || Auth::user()->role == 'petugas')
                        <li class="nav-item">
                            <a class="nav-link {{ Request::routeIs('peminjaman.riwayat') ? 'active' : '' }}" href="{{ route('peminjaman.riwayat') }}">
                                <i class="fas fa-history"></i>
                                Riwayat Pinjam
                            </a>
                        </li>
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>