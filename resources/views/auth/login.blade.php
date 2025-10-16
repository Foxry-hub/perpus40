    <!DOCTYPE html>
    <html>
    <head>
        <title>Login - Perpustakaan</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
        <style>
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
            }
            .card {
                background: rgba(255, 255, 255, 0.9);
                border-radius: 15px;
                box-shadow: 0 8px 32px rgba(0,0,0,0.1);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.18);
                transition: transform 0.3s ease;
            }
            .card:hover {
                transform: translateY(-5px);
            }
            .btn-primary {
                background: linear-gradient(to right, #667eea, #764ba2);
                border: none;
                padding: 10px 20px;
                transition: all 0.3s ease;
            }
            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(102,126,234,0.4);
            }
            .form-control {
                border-radius: 10px;
                padding: 12px;
            }
            .brand-title {
                background: linear-gradient(to right, #667eea, #764ba2);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
            }
            .password-toggle {
                cursor: pointer;
                padding: 0 12px;
                background: #f8f9fa;
                border: 1px solid #ced4da;
                border-left: none;
                border-top-right-radius: 10px;
                border-bottom-right-radius: 10px;
            }

            .form-control:focus {
                box-shadow: none !important;
                outline: none !important;
                border-color: #dee2e6 !important;
            }
            
            .password-toggle:hover {
                background: #e9ecef;
            }
            .input-group-text {
                border-top-left-radius: 10px;
                border-bottom-left-radius: 10px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <div class="card p-4">
                        <div class="text-center mb-4">
                            <i class="fas fa-book-reader fa-3x mb-3 brand-title"></i>
                            <h2 class="brand-title fw-bold">Perpustakaan SMK 40</h2>
                            <p class="text-muted">Silakan login untuk melanjutkan</p>
                        </div>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf
                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-envelope text-muted"></i>
                                    </span>
                                    <input type="email" name="email" class="form-control border-start-0" 
                                        placeholder="Email address" value="{{ old('email') }}" required>
                                </div>
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-end-0">
                                        <i class="fas fa-lock text-muted"></i>
                                    </span>
                                    <input type="password" name="password" class="form-control border-start-0 border-end-0" 
                                        id="password" placeholder="Password" required>
                                    <span class="password-toggle d-flex align-items-center" onclick="togglePassword('password')">
                                        <i class="fas fa-eye text-muted" id="password-toggle-icon"></i>
                                    </span>
                                </div>
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </button>
                        </form>

                        <div class="text-center">
                            <p class="mb-0">Belum punya akun? 
                                <a href="{{ route('register') }}" class="text-decoration-none">Daftar di sini</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            function togglePassword(inputId) {
                const passwordInput = document.getElementById(inputId);
                const toggleIcon = document.getElementById(inputId + '-toggle-icon');
                
                if (passwordInput.type === 'password') {
                    passwordInput.type = 'text';
                    toggleIcon.classList.remove('fa-eye');
                    toggleIcon.classList.add('fa-eye-slash');
                } else {
                    passwordInput.type = 'password';
                    toggleIcon.classList.remove('fa-eye-slash');
                    toggleIcon.classList.add('fa-eye');
                }
            }
        </script>
    </body>
    </html>     