<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login — Inventaris</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="{{ asset('sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <style>
        body { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; background: #1e3a8a; font-family: "Plus Jakarta Sans", system-ui, "Segoe UI", sans-serif; }
        .login-card { width: 100%; max-width: 860px; display: grid; grid-template-columns: 1fr 1fr; align-items: center; padding: 40px 0; border: 0; border-radius: 16px; box-shadow: 0 24px 48px -24px rgba(20, 28, 90, .55); }
        .illustration { display: block; width: 260px; max-width: 75%; margin: 0 auto; }
        .panel { padding: 0 48px; }
        h1 { margin-bottom: 28px; color: #1e293b; font-size: 22px; font-weight: 500; letter-spacing: .02em; text-align: center; }
        .login-card .form-control, .login-card .btn { height: 50px; border-radius: 50px; font-size: 14px; }
        .login-card .form-control { padding: 0 22px; }
        .login-card .btn { background: #2563eb; border-color: #2563eb; font-weight: 600; }
        .login-card .btn:hover, .login-card .btn:focus { background: #1d4ed8; border-color: #1d4ed8; box-shadow: 0 0 0 .2rem rgba(37, 99, 235, .25); }
        .alert { border: 0; border-radius: 50px; font-size: 13px; text-align: center; }
        @media (max-width: 720px) {
            .login-card { max-width: 400px; grid-template-columns: 1fr; padding: 28px 0 32px; }
            .illustration { width: 140px; margin-bottom: 20px; }
            .panel { padding: 0 24px; }
        }
    </style>
</head>
<body>
    <main class="card login-card">
        <img class="illustration" src="{{ asset('images/login-illustration.png') }}"
             alt="Petugas gudang memeriksa daftar barang di samping tumpukan kardus">

        <div class="panel">
            <h1>LOGIN INVENTARIS</h1>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ url('/login') }}">
                @csrf
                <div class="form-group">
                    <input type="text" name="username" class="form-control" placeholder="Username" aria-label="Username"
                           value="{{ old('username') }}" autocomplete="username" required autofocus>
                </div>
                <div class="form-group">
                    <input type="password" name="password" class="form-control" placeholder="Password" aria-label="Password"
                           autocomplete="current-password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Login</button>
            </form>
        </div>
    </main>
</body>
</html>
