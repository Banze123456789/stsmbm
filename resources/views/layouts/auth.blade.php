<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Sistema') }}</title>

    {{-- CSS principal --}}
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    {{-- Se você usa AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('vendor/adminlte/dist/css/adminlte.min.css') }}">

</head>

<body class="bg-light">

    @yield('content')

</body>
</html>