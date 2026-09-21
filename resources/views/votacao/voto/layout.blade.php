<!DOCTYPE html>
<html lang="pt-BR">
<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Sistema de Votação')</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

    <style>

        body{
            background:#f4f6f9;
            font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;
        }

        .header-votacao{

            background:#0069d9;
            color:#fff;
            padding:25px;
            text-align:center;
            margin-bottom:30px;
            box-shadow:0 2px 8px rgba(0,0,0,.15);

        }

        .header-votacao img{

            max-height:80px;
            margin-bottom:15px;

        }

        .container-votacao{

            max-width:1200px;
            margin:auto;
            margin-bottom:40px;

        }

        .card{

            border-radius:12px;
            box-shadow:0 3px 10px rgba(0,0,0,.10);

        }

        .btn-success{

            padding:12px 30px;
            font-size:18px;

        }

        footer{

            text-align:center;
            color:#777;
            margin-top:50px;
            padding:20px;

        }

    </style>

    @yield('css')

</head>

<body>

    {{-- Cabeçalho --}}

    <div class="header-votacao">

        {{-- Troque pela logo da Prefeitura ou da empresa --}}
        <img src="{{ asset('assets/img/SIS20.png') }}" alt="Logo">

        <h2 class="mb-1">
            Sistema Eletrônico de Votação
        </h2>

        <p class="mb-0">
            Vote com segurança e transparência.
        </p>

    </div>

    <div class="container container-votacao">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())

            <div class="alert alert-danger">

                <strong>Ocorreram erros:</strong>

                <ul class="mb-0 mt-2">

                    @foreach($errors->all() as $erro)

                        <li>{{ $erro }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        @yield('content')

    </div>

    <footer>

        <strong>Sistema de Votação</strong><br>

        {{ date('Y') }}

    </footer>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

    @yield('js')

</body>
</html>