<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Dashboard GOR</title>
    <link href="{{ asset('adminlte/css/adminlte.min.css') }}" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600&family=Barlow+Condensed:wght@700&display=swap"
        rel="stylesheet">
    <style>
        :root {
            --court: #0f6b4f;
            --court-deep: #0a3d30;
            --line: #f4faf7;
            --shuttle: #f2c230;
            --ink: #14231e;
        }

        body {
            font-family: Barlow, system-ui, sans-serif;
            color: var(--ink);
            background: #fff;
        }

        h1,
        .brand {
            font-family: "Barlow Condensed", "Arial Narrow", sans-serif;
            font-weight: 700;
        }

        .court-panel {
            position: relative;
            overflow: hidden;
            color: var(--line);
            background-color: var(--court-deep);
            background-size: cover;
            background-position: center;
        }

        .court-panel::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg,
                    rgba(10, 61, 48, 0.25) 0%,
                    rgba(10, 61, 48, 0.85) 100%);
        }

        .court-panel .content {
            position: relative;
            z-index: 1;
        }

        .brand {
            font-size: clamp(2.75rem, 5vw, 4.5rem);
            line-height: .95;
            max-width: 8ch;
        }

        .login-box {
            width: 100%;
            max-width: 24rem;
        }

        h1 {
            font-size: 2.5rem;
        }

        .form-control {
            padding: .75rem .9rem;
            border-color: #c5d3cd;
        }

        .form-control:focus {
            border-color: var(--court);
            box-shadow: 0 0 0 .25rem rgba(15, 107, 79, .18);
        }

        .form-check-input:checked {
            background-color: var(--court);
            border-color: var(--court);
        }

        .form-check-input:focus {
            box-shadow: 0 0 0 .25rem rgba(15, 107, 79, .18);
        }

        .btn-toggle {
            border: 1px solid #c5d3cd;
            color: var(--court-deep);
            min-width: 6.5rem;
        }

        .btn-toggle:hover {
            background: #eaf3ef;
        }

        .btn-masuk {
            background: var(--shuttle);
            border: 0;
            color: var(--ink);
            font-weight: 600;
            padding: .8rem;
        }

        .btn-masuk:hover,
        .btn-masuk:active {
            background: #dfae17 !important;
            color: var(--ink) !important;
        }

        .btn-masuk:focus-visible,
        .btn-toggle:focus-visible,
        a:focus-visible {
            outline: 3px solid var(--court-deep);
            outline-offset: 2px;
        }

        a {
            color: var(--court);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row min-vh-100">

            <aside class="court-panel col-lg-6 d-flex align-items-end p-4 p-lg-5"
                style="background-image: url('https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSCk8qWgXioQhKCRYaMcbO1yRZ45uwm5xQs6zoyIu114byP1PZpGZ17Vfk&s=10');">
                <div class="content">
                    <div class="brand">GOR Olahraga</div>
                    <p class="mt-3 mb-0 fs-5">Kelola sewa lapangan, barang, dan kafe.</p>
                </div>
            </aside>

            <main class="col-lg-6 d-flex align-items-center justify-content-center p-4 py-5">
                <div class="login-box">
                    <h1 class="mb-1">Masuk ke dashboard</h1>
                    <p class="text-secondary mb-4">Gunakan akun petugas GOR Anda.</p>

                    @if (session('status'))
                        <div class="alert alert-success" role="status">{{ session('status') }}</div>
                    @endif

                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-3">
                            <label for="email" class="form-label fw-medium">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror" autocomplete="username"
                                required autofocus>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label fw-medium">Kata sandi</label>
                            <div class="input-group has-validation">
                                <input type="password" id="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror"
                                    autocomplete="current-password" required>
                                <button type="button" class="btn btn-toggle" id="togglePassword"
                                    aria-controls="password">Tampilkan</button>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="remember" name="remember"
                                    @checked(old('remember'))>
                                <label class="form-check-label" for="remember">Ingat saya</label>
                            </div>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}">Lupa kata sandi?</a>
                            @endif
                        </div>

                        <button type="submit" class="btn btn-masuk w-100">Masuk</button>
                    </form>
                </div>
            </main>

        </div>
    </div>

    <script>
        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');

        toggle.addEventListener('click', () => {
            const hidden = password.type === 'password';
            password.type = hidden ? 'text' : 'password';
            toggle.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
        });
    </script>
</body>

</html>
