{{-- SIS20_ESCALA40H_CALENDARIO_INDIVIDUAL_V1 --}}
@php
    // O controller ja restringe $vinculos aos vinculos do usuario logado.
    // A selecao por colaborador enviada na URL nao pode ampliar essa colecao.
    $meuVinculo40h = $vinculos->first();
    $meusDias40h = $meuVinculo40h ? ($calendarios[$meuVinculo40h->id]['dias'] ?? []) : [];
    $meuResumo40h = $meuVinculo40h ? ($calendarios[$meuVinculo40h->id]['resumo'] ?? []) : [];
    $meuNome40h = $meuVinculo40h ? ($meuVinculo40h->colaborador->nome ?? $meuVinculo40h->usuario->nome ?? 'Analista de Suporte') : '';
    $semana40h = ['Dom', 'Seg', 'Ter', 'Qua', 'Qui', 'Sex', 'Sáb'];
    $primeiro40h = \Carbon\CarbonImmutable::create($ano, $mes, 1)->startOfDay();
@endphp
<style>
.sis20-40h-self{--e40blue:#175cb5;--e40border:#dee7f0;max-width:1400px;margin:0 auto 28px}
.sis20-40h-self .s40-profile,.sis20-40h-self .s40-card{background:#fff;border:1px solid var(--e40border);border-radius:14px;box-shadow:0 5px 24px rgba(21,47,87,.05);overflow:hidden}
.sis20-40h-self .s40-profile{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:18px 22px;margin-bottom:20px;flex-wrap:wrap}
.sis20-40h-self .s40-ident{display:flex;gap:12px;align-items:center}
.sis20-40h-self .s40-avatar{height:48px;width:48px;border-radius:13px;background:#eaf2ff;color:#155db7;display:grid;place-items:center;font-size:19px}
.sis20-40h-self .s40-ident strong{display:block;font-size:17px;color:#243850}
.sis20-40h-self .s40-ident small,.sis20-40h-self .s40-time small{display:block;color:#728198;font-size:12px}
.sis20-40h-self .s40-time strong{font-size:15px;color:#274968}
.sis20-40h-self .s40-content{display:grid;grid-template-columns:minmax(0,1fr) 280px;gap:18px;align-items:start}
.sis20-40h-self .s40-card-head{padding:15px 18px;border-bottom:1px solid var(--e40border);display:flex;justify-content:space-between;gap:12px;align-items:center;flex-wrap:wrap}
.sis20-40h-self .s40-card-head strong{font-size:16px;color:#273e59}
.sis20-40h-self .s40-calendar{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));gap:7px;padding:14px}
.sis20-40h-self .s40-week{text-align:center;font-size:12px;font-weight:700;color:#506887;padding:7px 3px}
.sis20-40h-self .s40-blank{min-height:75px}
.sis20-40h-self .s40-day{display:flex;min-height:102px;flex-direction:column;gap:7px;border:1px solid #dae3ec;background:#f9fbfd;border-radius:10px;padding:10px;text-decoration:none;color:#213c58;transition:border-color .15s,background .15s}
.sis20-40h-self .s40-day:hover,.sis20-40h-self .s40-day:focus{border-color:#2a73d6;background:#f0f7ff;color:#163e72;text-decoration:none}
.sis20-40h-self .s40-day.selected{outline:2px solid #246bd3;outline-offset:0}
.sis20-40h-self .s40-day .date{display:flex;align-items:center;justify-content:space-between;font-weight:800;font-size:14px}
.sis20-40h-self .s40-day .date small{color:#64788e;font-weight:500}
.sis20-40h-self .s40-day .status{font-size:11px;line-height:1.25;color:#3f5973}
.sis20-40h-self .s40-tag{border-radius:5px;padding:3px 7px;color:#fff;background:#6b788a;font-size:11px;font-weight:800;display:inline-block}
.sis20-40h-self .s40-tag.t{background:#1976d2}.sis20-40h-self .s40-tag.bh{background:#d7991d}.sis20-40h-self .s40-tag.fer{background:#12a478}.sis20-40h-self .s40-tag.af{background:#a14baa}.sis20-40h-self .s40-tag.ds{background:#768493}.sis20-40h-self .s40-tag.fh{background:#c05151}
.sis20-40h-self .s40-day.c-t{background:#f2f8ff}.sis20-40h-self .s40-day.c-fer{background:#ecfaf5}.sis20-40h-self .s40-day.c-fh{background:#fff4f1}.sis20-40h-self .s40-day.c-ds{background:#f4f6f8}
.sis20-40h-self .s40-info{padding:17px 19px}
.sis20-40h-self .s40-info .s40-picked{font-size:18px;font-weight:800;margin-bottom:13px;color:#28445f}
.sis20-40h-self .s40-info .s40-caption{display:block;color:#6d829a;font-size:12px;margin:12px 0 4px}
.sis20-40h-self .s40-info .s40-value{display:block;font-size:14px;color:#294563;font-weight:700}
.sis20-40h-self .s40-summary{padding:12px 19px}
.sis20-40h-self .s40-summary > div{display:flex;justify-content:space-between;align-items:center;gap:8px;padding:10px 0;border-bottom:1px solid #edf1f5;font-size:13px}
.sis20-40h-self .s40-summary > div:last-child{border-bottom:0}
.sis20-40h-self .s40-summary strong{color:#27445f;font-variant-numeric:tabular-nums}
.sis20-40h-self .s40-empty{padding:38px 20px;text-align:center;color:#6a7f96}
@media(max-width:1100px){.sis20-40h-self .s40-content{grid-template-columns:minmax(0,1fr)}}
@media(max-width:650px){.sis20-40h-self .s40-calendar{grid-template-columns:repeat(2,minmax(0,1fr));gap:8px;padding:10px}.sis20-40h-self .s40-week,.sis20-40h-self .s40-blank{display:none}.sis20-40h-self .s40-day{min-height:92px}.sis20-40h-self .s40-profile{padding:14px}}
@media print{.sis20-40h-self .s40-day{break-inside:avoid}.sis20-40h-self .s40-content{grid-template-columns:minmax(0,1fr)}.sis20-40h-self .s40-calendar{gap:3px}}
</style>
<div class="sis20-40h-self">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(!$meuVinculo40h)
        <div class="s40-card s40-empty">
            <i class="fas fa-user-clock fa-2x mb-2" aria-hidden="true"></i>
            <h4>Seu usuário ainda não está vinculado à Escala 40h</h4>
            <p>Solicite ao administrador a associação do seu usuário ao cadastro da escala.</p>
        </div>
    @else
        <div class="s40-profile">
            <div class="s40-ident">
                <span class="s40-avatar"><i class="fas fa-user" aria-hidden="true"></i></span>
                <div><strong>{{ $meuNome40h }}</strong><small>Meu calendário de trabalho · 40 horas semanais</small></div>
            </div>
            <div class="s40-time"><small>Horário de trabalho</small><strong>{{ substr($meuVinculo40h->hora_entrada,0,5) }} às {{ substr($meuVinculo40h->hora_saida,0,5) }}</strong></div>
        </div>
        <div class="s40-content">
            <div class="s40-card">
                <div class="s40-card-head"><strong><i class="far fa-calendar-alt mr-2" aria-hidden="true"></i>{{ $meses[$mes] }} de {{ $ano }}</strong><small>Selecione um dia para ver os detalhes</small></div>
                <div class="s40-calendar">
                    @foreach($semana40h as $nomeDia40h)
                        <div class="s40-week">{{ $nomeDia40h }}</div>
                    @endforeach
                    @for($espaco40h=0;$espaco40h<$primeiro40h->dayOfWeek;$espaco40h++)
                        <div class="s40-blank" aria-hidden="true"></div>
                    @endfor
                    @foreach($periodo['datas'] as $data40h)
                        @php
                            $item40h = $meusDias40h[$data40h->toDateString()] ?? null;
                            $codigo40h = strtoupper((string)($item40h['codigo'] ?? '-'));
                            $label40h = $item40h['rotulo'] ?? 'Sem escala';
                            $classe40h = strtolower($codigo40h);
                            $selecionado40h = $dataSelecionada->isSameDay($data40h);
                        @endphp
                        <a class="s40-day c-{{ $classe40h }} {{ $selecionado40h ? 'selected' : '' }}"
                           href="{{ route('escala40h.index', ['ano'=>$ano,'mes'=>$mes,'data'=>$data40h->toDateString()]) }}"
                           aria-label="{{ $data40h->format('d/m/Y') }}: {{ $label40h }}" {{ $selecionado40h ? 'aria-current=date' : '' }}>
                            <span class="date">{{ $data40h->format('d') }}<small>{{ $semana40h[$data40h->dayOfWeek] }}</small></span>
                            <span><b class="s40-tag {{ $classe40h }}">{{ $codigo40h }}</b></span>
                            <span class="status">{{ $label40h }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
            <div>
                <div class="s40-card mb-3">
                    <div class="s40-card-head"><strong><i class="far fa-calendar mr-2" aria-hidden="true"></i>Detalhes do dia</strong></div>
                    <div class="s40-info">
                        <div class="s40-picked">{{ $dataSelecionada->format('d/m/Y') }}</div>
                        @php $meuDiaSelecionado40h = $meusDias40h[$dataSelecionada->toDateString()] ?? null; @endphp
                        @if($meuDiaSelecionado40h)
                            <span class="s40-tag {{ strtolower($meuDiaSelecionado40h['codigo']) }}">{{ $meuDiaSelecionado40h['codigo'] }}</span>
                            <span class="s40-caption">Situação</span>
                            <span class="s40-value">{{ $meuDiaSelecionado40h['rotulo'] }}</span>
                            <span class="s40-caption">Jornada</span>
                            <span class="s40-value">{{ substr($meuVinculo40h->hora_entrada,0,5) }} às {{ substr($meuVinculo40h->hora_saida,0,5) }}</span>
                        @else
                            <span class="text-muted">Sem escala para esta data.</span>
                        @endif
                    </div>
                </div>
                <div class="s40-card">
                    <div class="s40-card-head"><strong><i class="fas fa-chart-bar mr-2" aria-hidden="true"></i>Resumo do mês</strong></div>
                    <div class="s40-summary">
                        @foreach(['T'=>'Trabalho','BH'=>'Banco de horas','FER'=>'Férias','AF'=>'Afastamento','DS'=>'Descanso','FH'=>'Feriado'] as $sigla40h => $rotuloResumo40h)
                            <div><span><b class="s40-tag {{ strtolower($sigla40h) }} mr-2">{{ $sigla40h }}</b>{{ $rotuloResumo40h }}</span><strong>{{ $meuResumo40h[$sigla40h] ?? 0 }}</strong></div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
