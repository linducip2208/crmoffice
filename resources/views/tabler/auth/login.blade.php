<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="robots" content="noindex, nofollow">
    <title>Masuk — {{ config('app.name', 'crmoffice') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link href="{{ asset('vendor/tabler/css/tabler.min.css') }}" rel="stylesheet">
    <style>
        :root { --tblr-primary: #059669; --tblr-primary-rgb: 5, 150, 105; --tblr-link-color: #059669; --tblr-link-hover-color: #047857; }
        a:focus-visible, button:focus-visible, input:focus-visible { outline: 2px solid #059669; outline-offset: 2px; }
    </style>
</head>
<body class="d-flex flex-column">
<div class="page page-center">
    <div class="container container-tight py-4">
        <div class="text-center mb-4">
            <a href="/" class="navbar-brand navbar-brand-autodark d-inline-flex align-items-center gap-2 text-decoration-none">
                <span class="navbar-brand-logo" style="width:36px;height:36px;border-radius:9px;display:inline-flex;align-items:center;justify-content:center;font-weight:800;color:#fff;background:linear-gradient(135deg,#10b981,#0d9488)" aria-hidden="true">c</span>
                <span class="fw-bold fs-4 text-body">{{ config('app.name', 'crmoffice') }}</span>
            </a>
        </div>
        <div class="card card-md">
            <div class="card-body">
                <h2 class="h2 text-center mb-4">Masuk ke akun Anda</h2>
                @if ($errors->any())
                    <div class="alert alert-important alert-danger" role="alert" aria-live="assertive">
                        {{ $errors->first() }}
                    </div>
                @endif
                <form method="POST" action="{{ route('login.attempt') }}" autocomplete="off" novalidate>
                    @csrf
                    <div class="mb-3">
                        <label class="form-label required" for="t-email">Alamat email</label>
                        <input type="email" id="t-email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@perusahaan.id" required autofocus autocomplete="email">
                        @error('email')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required" for="t-password">Kata sandi</label>
                        <div class="input-group input-group-flat">
                            <input type="password" id="t-password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required autocomplete="current-password">
                            <span class="input-group-text"><button type="button" id="t-toggle-pass" class="link-secondary btn btn-sm p-0 border-0 bg-transparent" aria-label="Tampilkan kata sandi"><x-ti name="eye" class="icon" /></button></span>
                        </div>
                        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-check">
                            <input type="checkbox" name="remember" value="1" class="form-check-input" @checked(old('remember'))>
                            <span class="form-check-label">Ingat saya di perangkat ini</span>
                        </label>
                    </div>
                    <div class="form-footer">
                        <button type="submit" class="btn btn-primary w-100">Masuk</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="text-center text-secondary mt-3">
            Portal klien? <a href="/portal/login" tabindex="-1">Masuk di sini</a>
        </div>
    </div>
</div>
<script src="{{ asset('vendor/tabler/js/tabler.min.js') }}"></script>
<script>
document.getElementById('t-toggle-pass').addEventListener('click', function () {
    var input = document.getElementById('t-password');
    var show = input.getAttribute('type') === 'password';
    input.setAttribute('type', show ? 'text' : 'password');
    this.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
});
</script>
</body>
</html>
