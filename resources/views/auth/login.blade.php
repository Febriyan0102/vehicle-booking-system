<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — VehicleFleet</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f2340 0%, #1e3a5f 55%, #2d5a9e 100%);
            min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 1rem;
        }
        .login-wrap { width: 100%; max-width: 440px; }
        .login-card { border: none; border-radius: 1.25rem; overflow: hidden; box-shadow: 0 24px 64px rgba(0,0,0,.35); }
        .login-head { background: linear-gradient(135deg, #1e3a5f, #2d5a9e); padding: 2.5rem 2rem 2rem; text-align: center; }
        .login-body { padding: 2rem; background: #fff; }
        .logo-wrap { width:72px;height:72px;background:rgba(240,165,0,.2);border:2px solid rgba(240,165,0,.4);border-radius:1.2rem;display:grid;place-items:center;margin:0 auto 1rem; }
        .form-control:focus { border-color: #2d5a9e; box-shadow: 0 0 0 .2rem rgba(45,90,158,.2); }
        .btn-login { background: linear-gradient(135deg, #1e3a5f, #2d5a9e); border: none; color: #fff; font-weight: 600; padding: .75rem; border-radius: .6rem; transition: opacity .15s; }
        .btn-login:hover { opacity: .9; color: #fff; }
        .input-group-text { background: #f8fafc; }
        .demo-box { background: #f8fafc; border-radius: .5rem; padding: .75rem 1rem; font-size: .78rem; }
    </style>
</head>
<body>
<div class="login-wrap">
    <div class="login-card">
        <div class="login-head">
            <div class="logo-wrap"><i class="bi bi-truck text-warning fs-3"></i></div>
            <h4 class="text-white fw-bold mb-1">VehicleFleet</h4>
            <p class="mb-0 text-white-50" style="font-size:.85rem">Sistem Manajemen Kendaraan Tambang Nikel</p>
        </div>
        <div class="login-body">
            @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show d-flex gap-2" role="alert">
                <i class="bi bi-exclamation-triangle-fill flex-shrink-0 mt-1"></i>
                <div>{{ $errors->first() }}</div>
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-envelope text-muted"></i></span>
                        <input type="email" name="email" value="{{ old('email') }}"
                               class="form-control border-start-0"
                               placeholder="nama@perusahaan.co.id" autofocus required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text border-end-0"><i class="bi bi-lock text-muted"></i></span>
                        <input type="password" name="password" id="pwdInput"
                               class="form-control border-end-0 border-start-0"
                               placeholder="••••••••" required>
                        <button type="button" class="input-group-text border-start-0 bg-white" onclick="togglePwd()" style="cursor:pointer">
                            <i class="bi bi-eye" id="pwdIcon" style="color:#94a3b8"></i>
                        </button>
                    </div>
                </div>
                <div class="mb-4 d-flex justify-content-between align-items-center">
                    <div class="form-check mb-0">
                        <input class="form-check-input" type="checkbox" name="remember" id="rememberMe">
                        <label class="form-check-label" for="rememberMe" style="font-size:.85rem">Ingat saya</label>
                    </div>
                </div>
                <button type="submit" class="btn btn-login w-100 mb-4">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Masuk ke Sistem
                </button>
            </form>

            <div class="demo-box">
                <div class="fw-semibold text-muted mb-2"><i class="bi bi-info-circle me-1"></i>Akun Demo</div>
                <div class="row g-1">
                    <div class="col-6 text-muted">Admin</div>
                    <div class="col-6"><code>admin@nickel.co.id</code></div>
                    <div class="col-6 text-muted">Approver L1</div>
                    <div class="col-6"><code>approver1@nickel.co.id</code></div>
                    <div class="col-6 text-muted">Approver L2</div>
                    <div class="col-6"><code>manager@nickel.co.id</code></div>
                    <div class="col-12 mt-1 text-center text-muted">Password: <code>password</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function togglePwd() {
    const i = document.getElementById('pwdInput'), ic = document.getElementById('pwdIcon');
    i.type = i.type === 'password' ? 'text' : 'password';
    ic.className = 'bi bi-' + (i.type === 'password' ? 'eye' : 'eye-slash');
}
</script>
</body>
</html>