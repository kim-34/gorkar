<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Masuk | Dashboard GOR' }}</title>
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
    {{ $slot }}
</body>

</html>
