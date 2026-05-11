<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        html, body { height: 100%; }
        body {
            margin: 0;
            display: flex;
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: .875rem;
        }

        /* painel esquerdo — imagem + branding */
        .auth-left {
            flex: 0 0 44%;
            background-color: #1c1c2e;
            background-image:
                linear-gradient(rgba(20,20,40,.78), rgba(20,20,40,.88)),
                url('https://images.unsplash.com/photo-1506905925346-21bda4d32df4?w=900&q=70');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 3rem;
            color: #fff;
        }
        .auth-left .brand-circle {
            width: 72px; height: 72px;
            background: rgba(255,255,255,.15);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 2rem;
            margin-bottom: 1.25rem;
        }
        .auth-left h1 {
            font-size: 1.4rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            text-align: center;
            margin-bottom: .5rem;
        }
        .auth-left p {
            color: rgba(255,255,255,.55);
            font-size: .83rem;
            text-align: center;
        }

        /* painel direito — formulário */
        .auth-right {
            flex: 1;
            background: #f4f3ef;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        .auth-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border: none;
            border-radius: .9rem;
            box-shadow: 0 4px 24px rgba(0,0,0,.1);
            padding: 2rem 2.25rem;
        }
        .auth-card h5 {
            font-size: 1.05rem;
            font-weight: 700;
            color: #222;
        }
        .form-label { font-weight: 600; font-size: .8rem; color: #555; }
        .form-control {
            border-radius: .5rem;
            border-color: #e0e0e0;
            font-size: .83rem;
        }
        .form-control:focus {
            border-color: #e91e63;
            box-shadow: 0 0 0 .2rem rgba(233,30,99,.15);
        }
        .btn-primary {
            background-color: #e91e63;
            border-color: #e91e63;
            border-radius: .5rem;
            font-weight: 600;
        }
        .btn-primary:hover { background-color: #c2185b; border-color: #c2185b; }

        @media (max-width: 767.98px) {
            .auth-left { display: none; }
        }
    </style>
</head>
<body>
    <div class="auth-left d-none d-md-flex">
        <div class="brand-circle"><i class="bi bi-bank"></i></div>
        <h1>{{ config('app.name') }}</h1>
        <p>Gestão tributária inteligente e segura.<br>Acesse com sua conta corporativa.</p>
    </div>
    <div class="auth-right">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
