<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>NOTES</title>
    <link rel="stylesheet" href= {{ asset('assets/bootstrap/bootstrap.min.css') }}>
    <link rel="stylesheet" href={{ asset('assets/fontawesome/css/all.min.css') }}>
    <link rel="shortcut icon" href= {{ asset('assets/images/favicon.png') }} type="image/png">
</head>
<body>

    @include('components.toast')
    @yield('content')

    <script src= {{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}></script>

    @if(session('success') || session('error'))
        <script>
            setTimeout(() => {
                document.querySelector('.toast').classList.remove('show')
            }, 3000)
        </script>
    @endif
</body>
</html>
