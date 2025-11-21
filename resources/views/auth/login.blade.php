<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Informasi Pemerintah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #1e3a8a;
            --secondary-color: #dc2626;
            --gold-color: #fbbf24;
        }

        body {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            min-height: 100vh;
            position: relative;
        }

        /* Garuda Pattern Background */
        body::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image: url('data:image/svg+xml,<svg width="60" height="60" xmlns="http://www.w3.org/2000/svg"><rect width="60" height="60" fill="none"/><circle cx="30" cy="30" r="1.5" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .login-container {
            position: relative;
            z-index: 1;
        }

        .login-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .card-header-custom {
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            color: white;
            padding: 2.5rem 2rem;
            position: relative;
        }

        .card-header-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><rect width="100" height="100" fill="none"/><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            opacity: 0.3;
        }

        .logo-garuda {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.2);
        }

        .logo-garuda i {
            font-size: 2.5rem;
            background: linear-gradient(135deg, #1e3a8a 0%, #dc2626 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .instansi-name {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.2);
        }

        .instansi-subtitle {
            font-size: 0.9rem;
            opacity: 0.95;
            font-weight: 400;
        }

        .form-control:focus {
            border-color: #1e3a8a;
            box-shadow: 0 0 0 0.2rem rgba(30, 58, 138, 0.25);
        }

        .btn-login {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border: none;
            padding: 0.875rem;
            font-weight: 600;
            transition: all 0.3s;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 0.5rem 1rem rgba(30, 58, 138, 0.4);
        }

        .input-group-text {
            background-color: #f1f5f9;
            border-right: none;
            border-color: #cbd5e1;
        }

        .form-control {
            border-left: none;
            border-color: #cbd5e1;
            padding: 0.75rem 1rem;
        }

        .form-control:focus ~ .input-group-text,
        .form-control:focus {
            border-color: #1e3a8a;
        }

        .password-toggle {
            cursor: pointer;
            background-color: #f1f5f9;
            transition: all 0.3s;
        }

        .password-toggle:hover {
            background-color: #e2e8f0;
        }

        .alert {
            border-radius: 0.5rem;
            border: none;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #991b1b;
            border-left: 4px solid #dc2626;
        }

        .alert-success {
            background-color: #d1fae5;
            color: #065f46;
            border-left: 4px solid #10b981;
        }

        .default-info {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-radius: 0.5rem;
            padding: 1rem;
            border-left: 4px solid #fbbf24;
        }

        .footer-text {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 0.5rem;
            padding: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.5rem 0;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #cbd5e1;
        }

        .divider span {
            padding: 0 1rem;
            color: #64748b;
            font-size: 0.875rem;
            font-weight: 500;
        }

        /* Badge Styles */
        .badge-official {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #78350f;
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-weight: 600;
            font-size: 0.75rem;
            display: inline-block;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Security Info */
        .security-info {
            background-color: #eff6ff;
            border-left: 4px solid #2563eb;
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-top: 1rem;
        }

        .security-info i {
            color: #2563eb;
        }

        /* Animation */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .login-card {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>
</head>
<body>
    <div class="container login-container">
        <div class="row justify-content-center align-items-center min-vh-100 py-5">
            <div class="col-md-5 col-lg-4">
                <div class="card login-card">
                    <div class="card-header-custom text-center">
                        <div class="logo-garuda">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <div class="badge-official">
                            <i class="fas fa-shield-alt me-1"></i> SISTEM RESMI PEMERINTAH
                        </div>
                        <h3 class="instansi-name mb-1">PEMERINTAH REPUBLIK INDONESIA</h3>
                        <p class="instansi-subtitle mb-0">Sistem Informasi Manajemen</p>
                    </div>

                    <div class="card-body p-4">
                        @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>Login Gagal!</strong> {{ $errors->first() }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Berhasil!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        @endif

                        <form method="POST" action="{{ route('login.post') }}" id="loginForm">
                            @csrf

                            <div class="mb-3">
                                <label for="username" class="form-label fw-semibold">
                                    <i class="fas fa-user me-1 text-primary"></i> Username / NIP
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-id-card text-muted"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control @error('username') is-invalid @enderror"
                                           id="username"
                                           name="username"
                                           value="{{ old('username') }}"
                                           placeholder="Masukkan Username atau NIP"
                                           required
                                           autofocus>
                                    @error('username')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="password" class="form-label fw-semibold">
                                    <i class="fas fa-lock me-1 text-primary"></i> Password
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-key text-muted"></i>
                                    </span>
                                    <input type="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           placeholder="Masukkan Password"
                                           required>
                                    <span class="input-group-text password-toggle" onclick="togglePassword()">
                                        <i class="fas fa-eye" id="toggleIcon"></i>
                                    </span>
                                    @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="d-grid mb-3">
                                <button type="submit" class="btn btn-primary btn-login">
                                    <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
                                </button>
                            </div>
                        </form>

                        <div class="divider">
                            <span>INFORMASI</span>
                        </div>

                        <div class="default-info">
                            <p class="mb-2 small fw-bold text-dark">
                                <i class="fas fa-info-circle me-1 text-warning"></i> Akun Default untuk Testing:
                            </p>
                            <div class="small text-dark">
                                <div class="mb-1">
                                    <i class="fas fa-user me-2 text-primary"></i>Username: <strong>admin</strong>
                                </div>
                                <div>
                                    <i class="fas fa-key me-2 text-primary"></i>Password: <strong>password</strong>
                                </div>
                            </div>
                        </div>

                        <div class="security-info">
                            <p class="mb-0 small">
                                <i class="fas fa-shield-alt me-2"></i>
                                <strong>Keamanan:</strong> Sistem ini dilindungi dan hanya untuk pengguna yang berwenang.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <div class="footer-text">
                        <p class="text-white small mb-2">
                            <i class="fas fa-building me-2"></i>
                            <strong>PEMERINTAH REPUBLIK INDONESIA</strong>
                        </p>
                        <p class="text-white small mb-0">
                            &copy; {{ date('Y') }} Sistem Informasi Manajemen. Hak Cipta Dilindungi.
                        </p>
                    </div>
                </div>

                <div class="text-center mt-3">
                    <div class="d-flex justify-content-center gap-3 flex-wrap">
                        <a href="#" class="text-white text-decoration-none small">
                            <i class="fas fa-phone me-1"></i> Bantuan
                        </a>
                        <span class="text-white">|</span>
                        <a href="#" class="text-white text-decoration-none small">
                            <i class="fas fa-book me-1"></i> Panduan
                        </a>
                        <span class="text-white">|</span>
                        <a href="#" class="text-white text-decoration-none small">
                            <i class="fas fa-envelope me-1"></i> Kontak
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const toggleIcon = document.getElementById('toggleIcon');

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

        // Auto dismiss alerts after 5 seconds
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function(alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            });
        }, 5000);

        // Prevent multiple form submissions
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            submitButton.disabled = true;
            submitButton.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Memproses...';
        });
    </script>
</body>
</html>
