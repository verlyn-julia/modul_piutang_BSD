<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Grosir Sembako</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #1e3a5f 0%, #2563eb 50%, #3b82f6 100%);
            display: flex; flex-direction: column;
            font-family: 'Segoe UI', sans-serif;
        }

        /* Header biru tua di atas */
        .login-header {
            background: #1a2a3a;
            text-align: center;
            padding: 32px 20px 28px;
            color: white;
        }
        .login-header .cart-icon {
            width: 56px; height: 56px;
            background: rgba(255,255,255,0.12);
            border-radius: 14px;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 12px;
            font-size: 26px;
        }
        .login-header h1 { font-size: 22px; font-weight: 700; margin: 0 0 4px; }
        .login-header p { font-size: 13px; color: #94a3b8; margin: 0; }

        /* Card form */
        .login-card {
            background: white;
            border-radius: 0;
            padding: 28px 28px 24px;
            flex: 1;
            max-width: 480px;
            margin: 0 auto;
            width: 100%;
        }

        /* Wrapper untuk posisi di tengah layar secara vertikal */
        .login-wrapper {
            display: flex; justify-content: center; align-items: center;
            flex: 1;
        }
        .login-box {
            width: 100%; max-width: 480px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        /* Form elements */
        .form-label { font-weight: 600; font-size: 14px; color: #374151; margin-bottom: 6px; }
        .input-group { border: 1.5px solid #d1d5db; border-radius: 8px; overflow: hidden; transition: border-color 0.2s; }
        .input-group:focus-within { border-color: #3b82f6; box-shadow: 0 0 0 3px rgba(59,130,246,0.15); }
        .input-group.is-invalid { border-color: #ef4444; }
        .input-group .input-icon {
            width: 42px; display: flex; align-items: center; justify-content: center;
            background: #f9fafb; color: #9ca3af; border: none;
        }
        .input-group input {
            flex: 1; border: none; outline: none;
            padding: 10px 12px; font-size: 14px; background: white;
        }
        .input-group input::placeholder { color: #9ca3af; }
        .input-group .btn-eye {
            width: 42px; display: flex; align-items: center; justify-content: center;
            background: white; color: #9ca3af; border: none; cursor: pointer;
        }
        .btn-login {
            width: 100%; padding: 12px;
            background: #3b82f6; color: white;
            border: none; border-radius: 8px;
            font-size: 15px; font-weight: 600;
            cursor: pointer; transition: background 0.2s;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            margin-top: 4px;
        }
        .btn-login:hover { background: #2563eb; }

        .form-check-label { font-size: 13px; color: #6b7280; }
        .link-register { color: #3b82f6; text-decoration: none; font-weight: 600; }
        .link-register:hover { text-decoration: underline; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca;
            color: #991b1b; border-radius: 8px;
            padding: 10px 14px; font-size: 13.5px;
            display: flex; align-items: center; gap: 8px;
        }
        .alert-success-login {
            background: #f0fdf4; border: 1px solid #bbf7d0;
            color: #166534; border-radius: 8px;
            padding: 10px 14px; font-size: 13.5px;
            display: flex; align-items: center; gap: 8px;
        }

        .divider { text-align: center; color: #9ca3af; font-size: 12px; margin: 4px 0 12px; }
        .register-link { text-align: center; font-size: 13px; color: #6b7280; }
    </style>
</head>
<body>

<div class="login-wrapper py-4 px-3">
    <div class="login-box">

        <!-- Header -->
        <div class="login-header">
            <div class="cart-icon"><i class="bi bi-cart3"></i></div>
            <h1>Grosir Sembako</h1>
            <p>Silakan login untuk melanjutkan</p>
        </div>

        <!-- Form -->
        <div class="login-card">

            @if(session('error'))
                <div class="alert-error mb-4">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    {{ session('error') }}
                </div>
            @endif
            @if(session('success'))
                <div class="alert-success-login mb-4">
                    <i class="bi bi-check-circle-fill"></i>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group {{ $errors->has('username') ? 'is-invalid' : '' }}">
                        <span class="input-icon"><i class="bi bi-person"></i></span>
                        <input type="text" name="username" placeholder="Masukkan username"
                               value="{{ old('username') }}" autocomplete="username">
                        @if($errors->has('username') || session('error'))
                            <span class="input-icon"><i class="bi bi-exclamation-circle text-danger"></i></span>
                        @endif
                    </div>
                    @error('username')
                        <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-lock"></i></span>
                        <input type="password" name="password" id="passwordInput"
                               placeholder="Masukkan password" autocomplete="current-password">
                        <button type="button" class="btn-eye" onclick="togglePassword()">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger mt-1" style="font-size:12px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label" for="remember">Ingat saya</label>
                    </div>
                </div>

                <button type="submit" class="btn-login">
                    <i class="bi bi-box-arrow-in-right"></i> Login
                </button>
            </form>

            <div class="divider mt-4">————————————————</div>
            <div class="register-link">
                Belum punya akun konsumen?
                <a href="#" class="link-register">Daftar sebagai Konsumen</a>
            </div>

            <!-- Dev hint -->
            <div class="mt-4 p-3 rounded" style="background:#f8fafc; font-size:12px; color:#64748b;">
                <strong>Akun Demo:</strong><br>
                Admin: <code>admin</code> / <code>admin123</code><br>
                Kasir: <code>kasir</code> / <code>kasir123</code>
            </div>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon  = document.getElementById('eyeIcon');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('bi-eye', 'bi-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('bi-eye-slash', 'bi-eye');
    }
}
</script>
</body>
</html>
