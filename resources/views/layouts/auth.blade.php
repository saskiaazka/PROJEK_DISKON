<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Matcha Monogatari</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon.png') }}">
    <link href="{{ asset('plugins/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <link href="{{ asset('css/colors/green.css') }}" id="theme" rel="stylesheet">
    <style>
        body {
            background-color: #E9F4E1;
            font-family: "Poppins", sans-serif;
            color: #2E3B2F;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .auth-card {
            width: 100%;
            max-width: 420px;
            border-radius: 12px;
            background: #F9FFF5;
            box-shadow: 0 6px 18px rgba(0,0,0,0.06);
            padding: 28px;
        }
        .auth-card h4 { color: #2e3b2f; margin-bottom: 12px; }
        .btn-success { background-color: #6a994e; border-color: #6a994e; }
        .btn-success:hover { background-color: #56853a; border-color: #56853a; }
    </style>
</head>

<body>
    <div class="auth-card">
        @yield('content')
    </div>

    <script src="{{ asset('plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('plugins/bootstrap/js/bootstrap.min.js') }}"></script>
</body>
</html>
