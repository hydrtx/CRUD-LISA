<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · SIM Karyawan Galangan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: radial-gradient(circle at 85% 15%, #125680 0%, #0b3d5c 45%, #061e30 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .login-card {
            width: 100%;
            max-width: 430px;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 24px 48px rgba(0, 0, 0, 0.3);
            background: #ffffff;
            overflow: hidden;
        }
        .login-logo {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg, #0b3d5c, #0284c7);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            box-shadow: 0 8px 18px rgba(2, 132, 199, 0.28);
        }
        .form-control {
            border-radius: 10px;
            padding: 0.6rem 0.9rem;
            border-color: #cbd5e1;
        }
        .form-control:focus {
            border-color: #0284c7;
            box-shadow: 0 0 0 3px rgba(2, 132, 199, 0.15);
        }
        .btn-login {
            background: linear-gradient(135deg, #0b3d5c, #0f527a);
            border: 0;
            border-radius: 10px;
            padding: 0.68rem;
            font-weight: 600;
            color: #fff;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-login:hover {
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(11, 61, 92, 0.3);
        }
    </style>
</head>
<body>
<div class="login-card p-4 p-sm-5">
    <div class="text-center mb-4">
        <div class="login-logo mb-3">
            <i class="bi bi-compass-fill"></i>
        </div>
        <h4 class="fw-bold mb-1" style="color:#0f172a;">SIM Karyawan</h4>
        <p class="text-muted mb-0" style="font-size:0.9rem;">PT Galangan Kapal · Portal Manajemen SDM</p>
    </div>

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:0.85rem;">Alamat Email</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius:10px 0 0 10px;">
                    <i class="bi bi-envelope"></i>
                </span>
                <input type="email" id="emailInput" name="email" value="{{ old('email') }}"
                       class="form-control border-start-0 @error('email') is-invalid @enderror"
                       style="border-radius:0 10px 10px 0;" placeholder="nama@galangan.test" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold" style="font-size:0.85rem;">Password</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius:10px 0 0 10px;">
                    <i class="bi bi-lock"></i>
                </span>
                <input type="password" id="passwordInput" name="password"
                       class="form-control border-start-0 border-end-0"
                       placeholder="••••••••" required>
                <button type="button" class="input-group-text bg-light border-start-0 text-muted"
                        style="border-radius:0 10px 10px 0;" onclick="togglePassword()">
                    <i class="bi bi-eye" id="eyeIcon"></i>
                </button>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label text-muted" for="remember" style="font-size:0.85rem;">Ingat saya</label>
            </div>
        </div>

        <button class="btn btn-login w-100 mb-3">
            Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
        </button>
    </form>

    <div class="border-top pt-3 mt-2">
        <div class="text-muted text-center mb-2" style="font-size:0.78rem;">Isi cepat akun demo:</div>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-secondary w-50" style="font-size:0.78rem;"
                    onclick="fillDemo('admin@galangan.test')">
                <i class="bi bi-shield-lock me-1"></i> Admin HRD
            </button>
            <button type="button" class="btn btn-sm btn-outline-secondary w-50" style="font-size:0.78rem;"
                    onclick="fillDemo('manajer@galangan.test')">
                <i class="bi bi-eye me-1"></i> Manajer
            </button>
        </div>
    </div>
</div>

<script>
function fillDemo(email) {
    document.getElementById('emailInput').value = email;
    document.getElementById('passwordInput').value = 'password';
}
function togglePassword() {
    const input = document.getElementById('passwordInput');
    const icon = document.getElementById('eyeIcon');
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