<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Roboto:wght@400;500;700&family=Montserrat&family=Poppins:wght@400;500;700&family=Open+Sans:wght@400;500;700&family=Raleway:wght@600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('assets/plugins/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ mix('/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ mix('/css/cms-auth-style.min.css') }}">
</head>
<body>
    <div class="d-flex flex-column justify-content-center align-items-center mt-5">
        <a href="{{ route('site.home.index') }}">
            <img class="logo" src="{{ asset('assets/img/mirantte_logo@2x.png') }}" alt="Logo Mirantte">
        </a>
    </div>

    @yield('content')

    <script src="{{ asset('assets/plugins/bootstrap/popper.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/jquery/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/sweetalert/sweetalert.js') }}"></script>
    <script src="{{ asset('assets/js/global.js') }}"></script>
</body>
</html>