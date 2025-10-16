<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan SMK 40 - Sistem Informasi Perpustakaan Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/custom.css') }}" rel="stylesheet">
    <style>
        /* Landing Page Specific Styles */
        .hero {
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.4;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
            color: #ffffff;
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: 100vh;
            display: flex;
            align-items: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            opacity: 0.4;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 15px rgba(37, 99, 235, 0.1);
            z-index: 1000;
            padding: 0.75rem 0;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 3rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 2rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: #2563eb;
            text-decoration: none;
            white-space: nowrap;
        }

        .logo svg {
            flex-shrink: 0;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
            align-items: center;
            flex-shrink: 0;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(37, 99, 235, 0.4);
        }

        .btn-outline {
            background: transparent;
            color: #2563eb;
            border: 2px solid #2563eb;
        }

        .btn-outline:hover {
            background: #2563eb;
            color: white;
            transform: translateY(-2px);
        }

        .hero-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 8rem 2rem 4rem;
            position: relative;
            z-index: 1;
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .hero-text h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            color: white;
        }

        .hero-text p {
            font-size: 1.25rem;
            margin-bottom: 2rem;
            color: white;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-large {
            padding: 1rem 2rem;
            font-size: 1.1rem;
        }

        .btn-white {
            background: white;
            color: #667eea;
        }

        .btn-white:hover {
            background: #f7f7f7;
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .hero-image {
            position: relative;
        }

        .book-illustration {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
            display: block;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% {
                transform: translateY(0px);
            }
            50% {
                transform: translateY(-20px);
            }
        }

        /* Features Section */
        .features {
            padding: 5rem 2rem;
            background: #f8f9fa;
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            color: #333;
            margin-bottom: 1rem;
        }

        .section-subtitle {
            text-align: center;
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 3rem;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
            margin-top: 3rem;
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
            color: white;
        }

        .feature-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
        }

        .feature-card p {
            color: #666;
            line-height: 1.8;
        }

        /* Stats Section */
        .stats {
            background: linear-gradient(135deg, #2563eb 0%, #1e3a8a 100%);
            color: white;
            padding: 4rem 2rem;
        }

        .stats-grid {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 3rem;
            text-align: center;
        }

        .stat-item h2 {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            color: rgb(255, 255, 255);
        }

        .stat-item p {
            font-size: 1.5rem;
            opacity: 0.9;
            color: rgb(0, 0, 0);
        }

        /* CTA Section */
        .cta {
            padding: 5rem 2rem;
            text-align: center;
            background: white;
        }

        .cta-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #333;
        }

        .cta p {
            font-size: 1.2rem;
            color: #666;
            margin-bottom: 2rem;
        }

        /* Footer */
        .footer {
            background: #2d3748;
            color: white;
            padding: 3rem 2rem 1rem;
        }

        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer h3 {
            font-size: 1.3rem;
            margin-bottom: 1rem;
        }

        .footer p, .footer a {
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            line-height: 2;
        }

        .footer a:hover {
            color: white;
        }

        .footer-bottom {
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            color: rgba(255, 255, 255, 0.6);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-grid {
                grid-template-columns: 1fr;
                text-align: center;
            }

            .hero-text h1 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                justify-content: center;
                flex-wrap: wrap;
            }

            .navbar-container {
                padding: 0 1.5rem;
                gap: 1rem;
            }
            
            .logo {
                font-size: 1.25rem;
            }
            
            .nav-buttons {
                gap: 0.5rem;
            }
            
            .btn {
                padding: 0.5rem 1rem;
                font-size: 0.9rem;
            }

            .features-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 480px) {
            .logo {
                font-size: 1.1rem;
            }
            
            .nav-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
            
            .btn {
                padding: 0.5rem 0.875rem;
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="navbar-container">
            <a href="/" class="logo">
                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4 19.5C4 18.837 4.26339 18.2011 4.73223 17.7322C5.20107 17.2634 5.83696 17 6.5 17H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M6.5 2H20V22H6.5C5.83696 22 5.20107 21.7366 4.73223 21.2678C4.26339 20.7989 4 20.163 4 19.5V4.5C4 3.83696 4.26339 3.20107 4.73223 2.73223C5.20107 2.26339 5.83696 2 6.5 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Perpustakaan SMK 40
            </a>
            <div class="nav-buttons">
                <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <div class="hero-grid">
                <div class="hero-text">
                    <h1>Perpustakaan Digital SMK 40</h1>
                    <p>Akses ribuan koleksi buku digital, kelola peminjaman dengan mudah, dan tingkatkan literasi Anda bersama kami.</p>
                    <div class="hero-buttons">
                        <a href="{{ route('register') }}" class="btn btn-large btn-white">Mulai Sekarang</a>
                        <a href="{{ route('login') }}" class="btn btn-large btn-outline" style="color: white; border-color: white;">Masuk</a>
                    </div>
                </div>
                <div class="hero-image">
                    <svg class="book-illustration" viewBox="0 0 500 500" xmlns="http://www.w3.org/2000/svg">
                        <!-- Book Stack Illustration -->
                        <rect x="150" y="250" width="200" height="30" fill="#fff" opacity="0.9" rx="4"/>
                        <rect x="140" y="220" width="220" height="30" fill="#fff" opacity="0.95" rx="4"/>
                        <rect x="130" y="190" width="240" height="30" fill="#fff" rx="4"/>
                        
                        <!-- Open Book -->
                        <path d="M100 150 Q250 100 400 150 L400 280 Q250 230 100 280 Z" fill="#fff" opacity="0.95"/>
                        <line x1="250" y1="100" x2="250" y2="230" stroke="#667eea" stroke-width="3"/>
                        
                        <!-- Bookmark -->
                        <rect x="320" y="100" width="20" height="80" fill="#fbbf24" opacity="0.8" rx="2"/>
                        
                        <!-- Floating elements -->
                        <circle cx="80" cy="80" r="10" fill="#fff" opacity="0.6"/>
                        <circle cx="420" cy="100" r="15" fill="#fff" opacity="0.5"/>
                        <circle cx="400" cy="320" r="8" fill="#fff" opacity="0.7"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="features-container">
            <h2 class="section-title">Fitur Unggulan</h2>
            <p class="section-subtitle">Nikmati berbagai kemudahan dalam mengelola perpustakaan digital</p>
            
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        📚
                    </div>
                    <h3>Katalog Buku Digital</h3>
                    <p>Akses ribuan koleksi buku digital dengan sistem pencarian yang mudah dan cepat.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        ⚡
                    </div>
                    <h3>Peminjaman Cepat</h3>
                    <p>Proses peminjaman buku yang mudah dan cepat dengan sistem approval online.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        📊
                    </div>
                    <h3>Riwayat Peminjaman</h3>
                    <p>Pantau riwayat peminjaman Anda dengan mudah dan kelola jadwal pengembalian.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        🔔
                    </div>
                    <h3>Notifikasi Real-time</h3>
                    <p>Dapatkan notifikasi untuk approval peminjaman, pengingat jatuh tempo, dan update terbaru.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        💬
                    </div>
                    <h3>Review & Rating</h3>
                    <p>Bagikan pendapat Anda tentang buku dengan fitur komentar dan rating.</p>
                </div>
                
                <div class="feature-card">
                    <div class="feature-icon">
                        📱
                    </div>
                    <h3>Responsive Design</h3>
                    <p>Akses perpustakaan dari berbagai perangkat: desktop, tablet, atau smartphone.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="stats-grid">
            <div class="stat-item">
                <h2>1000+</h2>
                <p>Koleksi Buku</p>
            </div>
            <div class="stat-item">
                <h2>500+</h2>
                <p>Anggota Aktif</p>
            </div>
            <div class="stat-item">
                <h2>24/7</h2>
                <p>Akses Online</p>
            </div>
            <div class="stat-item">
                <h2>100%</h2>
                <p>Digital</p>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="cta-content">
            <h2>Siap Memulai Perjalanan Literasi Anda?</h2>
            <p>Bergabunglah dengan ribuan siswa lainnya yang sudah menikmati kemudahan perpustakaan digital kami.</p>
            <div class="hero-buttons" style="justify-content: center;">
                <a href="{{ route('register') }}" class="btn btn-large btn-primary">Daftar Gratis</a>
                <a href="{{ route('login') }}" class="btn btn-large btn-outline">Sudah Punya Akun?</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="footer-content">
            <div>
                <h3>Perpustakaan SMK 40</h3>
                <p>Sistem Informasi Perpustakaan Digital yang memudahkan pengelolaan dan akses koleksi buku untuk seluruh siswa.</p>
            </div>
            <div>
                <h3>Link Cepat</h3>
                <p><a href="{{ route('login') }}">Masuk</a></p>
                <p><a href="{{ route('register') }}">Daftar</a></p>
                <p><a href="#features">Fitur</a></p>
            </div>
            <div>
                <h3>Kontak</h3>
                <p>Email: perpustakaan@smk40.sch.id</p>
                <p>Telepon: (021) 1234-5678</p>
                <p>Alamat: Jl. Pendidikan No. 40, Jakarta</p>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Perpustakaan SMK 40. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
