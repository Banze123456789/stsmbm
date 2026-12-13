
@php
    $telefone = trim((string) ($pessoa['telefone'] ?? ''));
    $telefoneLink = preg_replace('/\D+/', '', $telefone);

    $foto = trim((string) ($pessoa['foto'] ?? ''));
    $fotoUrl = $foto !== ''
        ? asset('storage/' . ltrim($foto, '/'))
        : null;
@endphp

<div class="pa-person">
    <span class="pa-avatar">
        @if($fotoUrl)
            <img class="pa-avatar-foto"
                 src="{{ $fotoUrl }}"
                 alt="Foto de {{ $pessoa['nome'] }}"
                 loading="lazy"
                 onerror="this.hidden=true;this.nextElementSibling.hidden=false;">

            <i class="fas fa-user" aria-hidden="true" hidden></i>
        @else
            <i class="fas fa-user" aria-hidden="true"></i>
        @endif
    </span>

    <div class="pa-person-main">
        <strong>{{ $pessoa['nome'] }}</strong>

        <div class="pa-meta">
            @if($tipo === '12x36')
                <span>
                    <i class="fas fa-users"></i>
                    Equipe {{ $pessoa['equipe'] ?: '—' }}
                </span>
            @endif

            <span>
                <i class="far fa-clock"></i>
                {{ $pessoa['horario'] }}
            </span>

            @if(($pessoa['cobertura'] ?? false))
                <span class="coverage">
                    <i class="fas fa-random"></i>
                    Cobertura
                </span>
            @endif
        </div>

        @if(($pessoa['cobertura'] ?? false) && !empty($pessoa['substituindo']))
            <small class="pa-substitute">
                Substituindo {{ $pessoa['substituindo'] }}
            </small>
        @endif
    </div>

    <div class="pa-contact">
        <small>Telefone</small>

        @if($telefone !== '')
            <a href="tel:{{ $telefoneLink }}">
                <i class="fas fa-phone-alt"></i>
                {{ $telefone }}
            </a>
        @else
            <span>
                <i class="fas fa-phone-slash"></i>
                Não informado
            </span>
        @endif
    </div>
</div>
