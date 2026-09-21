
@php($logout_url = route('logout'))
@php($profile_url = View::getSection('profile_url') ?? config('adminlte.profile_url', 'perfil'))

@if (config('adminlte.usermenu_profile_url', false))
    @php($profile_url = Auth::user()->adminlte_profile_url())
@endif

@if (config('adminlte.use_route_url', false))
    @php($profile_url = $profile_url ? route($profile_url) : '')
    @php($logout_url = $logout_url ? route('logout') : '')
@else
    @php($profile_url = $profile_url ? url($profile_url) : '')
    @php($logout_url = $logout_url ? url('logout') : '')
@endif

@php($user = Auth::user())


{{-- RELÓGIO --}}
<li class="nav-item d-none d-md-block">
    <span class="nav-link font-weight-bold" id="relogio"></span>
</li>



{{-- MENU USUÁRIO --}}
<li class="nav-item dropdown user-menu">

    <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">


        {{-- FOTO --}}
        <img
            src="{{ !empty($user->foto)
                ? asset('storage/'.$user->foto)
                : asset('assets/img/avatar.png') }}"
            style="
                width:70px;
                height:70px;
                object-fit:cover;
                border-radius:50%;
            "
            alt="avatar"
        /><br>

        {{-- NOME + UNIDADE --}}
        <span class="d-none d-md-inline">

            {{ $user->nome ?? $user->name }}

            @php($unidade = $user->unidade ?? null)


            @if(!empty($user->unidade_nome))

                <div style="font-size:11px;color:#007bff;font-weight:600;">
                    {{ $user->unidade_nome }}
                </div>

            @elseif($unidade && isset($unidade->nome))

                <div style="font-size:11px;color:#007bff;font-weight:600;">
                    {{ $unidade->nome }}
                </div>

            @endif


        </span>


    </a>

    <br><br><br><br>

    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">


        <li class="user-footer">


            <a href="{{ route('perfil') }}"
               class="btn btn-default btn-flat">
                Perfil
            </a>


            <a class="btn btn-default btn-flat float-right"
               href="#"
               onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                Sair
            </a>



            <form id="logout-form"
                  action="{{ $logout_url }}"
                  method="POST"
                  style="display:none;">
                @csrf
            </form>



        </li>


    </ul>


</li>



<script>

let horaServidor = new Date("{{ now()->format('Y/m/d H:i:s') }}");


function atualizarRelogio(){


    horaServidor.setSeconds(
        horaServidor.getSeconds() + 1
    );


    let data = horaServidor.toLocaleDateString('pt-BR');


    let hora = horaServidor
        .getHours()
        .toString()
        .padStart(2,'0');


    let minuto = horaServidor
        .getMinutes()
        .toString()
        .padStart(2,'0');


    let segundo = horaServidor
        .getSeconds()
        .toString()
        .padStart(2,'0');



    let relogio = document.getElementById('relogio');


    if(relogio){

        relogio.innerHTML =
            '🕒 ' + data + ' ' + hora + ':' + minuto + ':' + segundo;

    }


}



atualizarRelogio();


setInterval(atualizarRelogio,1000);


</script>

