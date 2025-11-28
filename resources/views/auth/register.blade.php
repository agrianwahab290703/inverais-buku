<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Inventaris Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0056b3;
            --dark-blue: #003d82;
            --light-blue: #e6f2ff;
        }

        body {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 20px 0;
        }

        .register-container {
            max-width: 500px;
            width: 100%;
            padding: 20px;
        }

        .register-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            padding: 40px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header i {
            font-size: 3rem;
            color: var(--primary-blue);
            margin-bottom: 15px;
        }

        .register-header h2 {
            color: var(--dark-blue);
            font-weight: 700;
            margin-bottom: 5px;
        }

        .register-header p {
            color: #6c757d;
            font-size: 0.9rem;
        }

        .form-control:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 0 0.25rem rgba(0, 86, 179, 0.25);
        }

        .btn-register {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--dark-blue) 100%);
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px;
            width: 100%;
            border-radius: 8px;
            transition: transform 0.2s;
        }

        .btn-register:hover {
            background: linear-gradient(135deg, var(--dark-blue) 0%, var(--primary-blue) 100%);
            transform: translateY(-2px);
        }

        .link-secondary {
            color: var(--primary-blue);
            text-decoration: none;
        }

        .link-secondary:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="register-container">
        <div class="register-card">
            <div class="register-header">
                <i class="bi bi-person-plus"></i>
                <h2>Daftar Akun</h2>
                <p>Buat akun baru untuk mengakses sistem</p>
            </div>

            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required autofocus>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                        <input type="email" class="form-control" id="email" name="email" 
                               value="{{ old('email') }}" placeholder="nama@email.com" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock"></i></span>
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Minimal 8 karakter" required>
                    </div>
                    <div class="mt-2">
                        <div class="password-strength-meter">
                            <div class="password-strength-bar" id="password-strength-bar"></div>
                        </div>
                        <small id="password-strength-text" class="text-muted"></small>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <strong>Password harus mengandung:</strong>
                            <ul class="mb-0 mt-1" style="font-size: 0.85rem;">
                                <li id="req-length" class="text-danger">Minimal 8 karakter</li>
                                <li id="req-uppercase" class="text-danger">1 huruf besar (A-Z)</li>
                                <li id="req-lowercase" class="text-danger">1 huruf kecil (a-z)</li>
                                <li id="req-number" class="text-danger">1 angka (0-9)</li>
                                <li id="req-symbol" class="text-danger">1 simbol (@$!%*?&#)</li>
                            </ul>
                        </small>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" 
                               placeholder="Ulangi password" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-register" id="register-btn">
                    <i class="bi bi-person-check me-2"></i>Daftar
                </button>
            </form>

            <div class="text-center mt-3">
                <small>Sudah punya akun? <a href="{{ route('login') }}" class="link-secondary">Masuk di sini</a></small>
            </div>
        </div>

        <div class="text-center mt-3">
            <small class="text-white">&copy; {{ date('Y') }} Sistem Inventaris Buku</small>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('password-strength-bar');
        const strengthText = document.getElementById('password-strength-text');
        const registerBtn = document.getElementById('register-btn');

        const requirements = {
            length: document.getElementById('req-length'),
            uppercase: document.getElementById('req-uppercase'),
            lowercase: document.getElementById('req-lowercase'),
            number: document.getElementById('req-number'),
            symbol: document.getElementById('req-symbol')
        };

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;
            let metRequirements = 0;

            // Check requirements
            if (password.length >= 8) {
                requirements.length.classList.remove('text-danger');
                requirements.length.classList.add('text-success');
                strength += 20;
                metRequirements++;
            } else {
                requirements.length.classList.remove('text-success');
                requirements.length.classList.add('text-danger');
            }

            if (/[A-Z]/.test(password)) {
                requirements.uppercase.classList.remove('text-danger');
                requirements.uppercase.classList.add('text-success');
                strength += 20;
                metRequirements++;
            } else {
                requirements.uppercase.classList.remove('text-success');
                requirements.uppercase.classList.add('text-danger');
            }

            if (/[a-z]/.test(password)) {
                requirements.lowercase.classList.remove('text-danger');
                requirements.lowercase.classList.add('text-success');
                strength += 20;
                metRequirements++;
            } else {
                requirements.lowercase.classList.remove('text-success');
                requirements.lowercase.classList.add('text-danger');
            }

            if (/\d/.test(password)) {
                requirements.number.classList.remove('text-danger');
                requirements.number.classList.add('text-success');
                strength += 20;
                metRequirements++;
            } else {
                requirements.number.classList.remove('text-success');
                requirements.number.classList.add('text-danger');
            }

            if (/[@$!%*?&#]/.test(password)) {
                requirements.symbol.classList.remove('text-danger');
                requirements.symbol.classList.add('text-success');
                strength += 20;
                metRequirements++;
            } else {
                requirements.symbol.classList.remove('text-success');
                requirements.symbol.classList.add('text-danger');
            }

            // Update strength bar
            strengthBar.style.width = strength + '%';
            
            if (strength === 0) {
                strengthBar.style.backgroundColor = '#dee2e6';
                strengthText.textContent = '';
            } else if (strength <= 40) {
                strengthBar.style.backgroundColor = '#dc3545';
                strengthText.textContent = 'Lemah';
                strengthText.style.color = '#dc3545';
            } else if (strength <= 60) {
                strengthBar.style.backgroundColor = '#ffc107';
                strengthText.textContent = 'Sedang';
                strengthText.style.color = '#ffc107';
            } else if (strength <= 80) {
                strengthBar.style.backgroundColor = '#17a2b8';
                strengthText.textContent = 'Baik';
                strengthText.style.color = '#17a2b8';
            } else {
                strengthBar.style.backgroundColor = '#28a745';
                strengthText.textContent = 'Kuat';
                strengthText.style.color = '#28a745';
            }

            // Enable/disable register button
            registerBtn.disabled = metRequirements < 5;
        });
    </script>
    <style>
        .password-strength-meter {
            height: 5px;
            background-color: #e9ecef;
            border-radius: 3px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            transition: width 0.3s, background-color 0.3s;
            background-color: #dee2e6;
        }

        #register-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
    </style>
</body>

</html>
