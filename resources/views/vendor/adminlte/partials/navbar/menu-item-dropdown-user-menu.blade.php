@php($logout_url = route('logout'))

@php(
    $profile_url = View::getSection('profile_url')
        ?? config('adminlte.profile_url', 'perfil')
)

@if (config('adminlte.usermenu_profile_url', false))

    @php(
        $profile_url = Auth::user()->adminlte_profile_url()
    )

@endif

@if (config('adminlte.use_route_url', false))

    @php(
        $profile_url = $profile_url
            ? route($profile_url)
            : ''
    )

    @php(
        $logout_url = $logout_url
            ? route('logout')
            : ''
    )

@else

    @php(
        $profile_url = $profile_url
            ? url($profile_url)
            : ''
    )

    @php(
        $logout_url = $logout_url
            ? url('logout')
            : ''
    )

@endif

@php($user = Auth::user())

@php($unidade = $user->unidade ?? null)


{{-- ==========================================================
     RELÓGIO
     ========================================================== --}}

<li class="nav-item d-none d-md-flex align-items-center">

    <span
        class="nav-link font-weight-bold"
        id="relogio"
        style="
            white-space:nowrap;
            padding:0 12px;
            font-size:14px;
            line-height:1;
            color:#6c757d;

            display:flex;
            align-items:center;
        "
    >

        <i
            class="far fa-clock mr-1"
            style="
                font-size:15px;
            "
        ></i>

        <span id="relogio-text"></span>

    </span>

</li>


{{-- ==========================================================
     MENU DO USUÁRIO
     ========================================================== --}}

<li
    class="nav-item dropdown user-menu"
    style="
        height:64px;
        min-height:64px;

        display:flex;
        align-items:center;

        margin:0;
        padding:0;
    "
>

    <a
        href="#"
        class="nav-link dropdown-toggle"
        data-toggle="dropdown"

        style="
            height:64px;
            min-height:64px;

            padding:0 12px 0 8px;

            display:flex;
            align-items:center;

            margin:0;

            background:#fff;

            line-height:1;
        "
    >

        {{-- ==================================================
             FOTO
             ================================================== --}}

        <img
            src="{{ !empty($user->foto)
                ? asset('storage/'.$user->foto)
                : asset('assets/img/avatar.png') }}"

            alt="avatar"

            style="
                width:56px;
                height:56px;

                min-width:56px;
                min-height:56px;

                max-width:56px;
                max-height:56px;

                object-fit:cover;

                border-radius:50%;

                margin:0 10px 0 0;
                padding:0;

                display:block;

                flex-shrink:0;
            "
        >


        {{-- ==================================================
             NOME + UNIDADE
             ================================================== --}}

        <span
            class="d-none d-md-flex flex-column justify-content-center"

            style="
                height:56px;

                margin:0;
                padding:0;

                line-height:1.15;

                white-space:nowrap;
            "
        >

            {{-- NOME --}}

            <span
                style="
                    font-size:12px;

                    font-weight:700;

                    color:#343a40;

                    line-height:1.15;
                "
            >
                {{ $user->nome ?? $user->name }}
            </span>


            {{-- UNIDADE --}}

            @if(!empty($user->unidade_nome))

                <span
                    style="
                        font-size:10px;

                        color:#007bff;

                        font-weight:600;

                        margin-top:3px;

                        line-height:1;
                    "
                >
                    {{ $user->unidade_nome }}
                </span>

            @elseif($unidade && isset($unidade->nome))

                <span
                    style="
                        font-size:10px;

                        color:#007bff;

                        font-weight:600;

                        margin-top:3px;

                        line-height:1;
                    "
                >
                    {{ $unidade->nome }}
                </span>

            @endif

        </span>

    </a>


    {{-- ==========================================================
         DROPDOWN
         ========================================================== --}}

    <ul
        class="dropdown-menu dropdown-menu-lg dropdown-menu-right"

        style="
            width:320px;

            padding:0;
            margin-top:0;

            border:0;

            box-shadow:0 4px 15px rgba(0,0,0,.20);

            border-radius:0 0 6px 6px;

            overflow:hidden;
        "
    >

        {{-- CABEÇALHO --}}

        <li>

            <div
                style="
                    background:#007bff;
                    color:#fff;

                    padding:20px;

                    text-align:center;
                "
            >

                <img
                    src="{{ !empty($user->foto)
                        ? asset('storage/'.$user->foto)
                        : asset('assets/img/avatar.png') }}"

                    alt="avatar"

                    style="
                        width:90px;
                        height:90px;

                        object-fit:cover;

                        border-radius:50%;

                        border:4px solid #fff;

                        box-shadow:0 2px 6px rgba(0,0,0,.20);
                    "
                >

                <div
                    style="
                        font-size:17px;
                        font-weight:600;

                        margin-top:10px;
                    "
                >
                    {{ $user->nome ?? $user->name }}
                </div>


                @if(!empty($user->unidade_nome))

                    <div
                        style="
                            font-size:13px;
                            font-weight:600;

                            margin-top:4px;
                        "
                    >
                        {{ $user->unidade_nome }}
                    </div>

                @elseif($unidade && isset($unidade->nome))

                    <div
                        style="
                            font-size:13px;
                            font-weight:600;

                            margin-top:4px;
                        "
                    >
                        {{ $unidade->nome }}
                    </div>

                @endif

            </div>

        </li>


        {{-- PERFIL --}}

        <li>

            <a
                href="{{ route('perfil') }}"

                style="
                    display:block;

                    padding:15px 20px;

                    color:#343a40;

                    border-bottom:1px solid #e9ecef;

                    font-size:15px;
                "
            >

                <i class="fas fa-user mr-2"></i>

                Perfil

            </a>

        </li>


        {{-- SAIR --}}

        <li>

            <a
                href="#"

                onclick="
                    event.preventDefault();
                    document.getElementById('logout-form').submit();
                "

                style="
                    display:block;

                    padding:15px 20px;

                    color:#dc3545;

                    font-size:15px;
                "
            >

                <i class="fas fa-sign-out-alt mr-2"></i>

                Sair

            </a>

        </li>


        {{-- LOGOUT --}}

        <form
            id="logout-form"
            action="{{ $logout_url }}"
            method="POST"
            style="display:none;"
        >
            @csrf
        </form>

    </ul>

</li>


{{-- ==========================================================
     RELÓGIO
     ========================================================== --}}

<script>

let horaServidor = new Date(
    "{{ now()->format('Y/m/d H:i:s') }}"
);

function atualizarRelogio()
{
    horaServidor.setSeconds(
        horaServidor.getSeconds() + 1
    );

    let data =
        horaServidor.toLocaleDateString('pt-BR');

    let hora =
        horaServidor
            .getHours()
            .toString()
            .padStart(2, '0');

    let minuto =
        horaServidor
            .getMinutes()
            .toString()
            .padStart(2, '0');

    let segundo =
        horaServidor
            .getSeconds()
            .toString()
            .padStart(2, '0');

    let relogio =
        document.getElementById('relogio-text');

    if (relogio) {

        relogio.innerHTML =
            data +
            ' ' +
            hora +
            ':' +
            minuto +
            ':' +
            segundo;
    }
}

atualizarRelogio();

setInterval(
    atualizarRelogio,
    1000
);

</script>