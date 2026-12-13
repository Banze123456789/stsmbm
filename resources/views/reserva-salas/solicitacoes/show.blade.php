@extends('adminlte::page')







@section('title', $solicitacao->status === 'pre_solicitada' ? 'Editar Reserva de Sala' : 'Visualizar Reserva de Sala')







@section('content_header')



    <div class="reserva-topo">



        <div class="reserva-topo-titulo">



            <div class="reserva-topo-icone">



                <i class="fas {{ $solicitacao->status === 'pre_solicitada' ? 'fa-edit' : 'fa-eye' }}"></i>



            </div>



            <div>



                <h1>{{ $solicitacao->status === 'pre_solicitada' ? 'Editar Solicitação de Reserva' : 'Visualizar Solicitação de Reserva' }}</h1>



                <small>



                    @if($solicitacao->status === 'pre_solicitada')



                        Altere os dados abaixo para atualizar a solicitação de reserva.



                    @else



                        Visualização dos dados da solicitação de reserva.



                    @endif



                </small>



                <div class="reserva-aviso-prazo"><i class="fas fa-clock mr-1"></i><strong>Status atual:</strong>&#x20;



                    @if($solicitacao->status === 'pre_solicitada')



                        <span>Pré-solicitada (Permite edição)</span>



                    @elseif($solicitacao->status === 'agendado')



                        <span>Reserva confirmada</span>



                    @elseif($solicitacao->status === 'cancelada')



                        <span>Cancelada</span>



                    @else



                        <span>{{ $solicitacao->status }}</span>



                    @endif



                </div>



            </div>



        </div>







        <div class="reserva-topo-direita">



            <div class="reserva-breadcrumb">



                <i class="fas fa-home"></i>



                <span>Início</span>



                <i class="fas fa-chevron-right"></i>



                <span>Reserva de Salas</span>



                <i class="fas fa-chevron-right"></i>



                <span>{{ $solicitacao->status === 'pre_solicitada' ? 'Editar Solicitação' : 'Visualizar Solicitação' }}</span>



            </div>



            <a href="{{ route('reserva-salas.index') }}" class="btn btn-secondary reserva-voltar-topo">



                <i class="fas fa-arrow-left mr-1"></i>



                Voltar



            </a>



        </div>



    </div>



@stop







@section('content')







@if($errors->any())



    <div class="alert alert-danger">



        <i class="fas fa-exclamation-triangle mr-1"></i>



        <strong>Verifique os campos abaixo:</strong>



        <ul class="mb-0 mt-2">



            @foreach($errors->all() as $error)



                <li>{{ $error }}</li>



            @endforeach



        </ul>



    </div>



@endif







@if(session('error'))



    <div class="alert alert-danger">



        <i class="fas fa-exclamation-triangle mr-1"></i>



        {{ session('error') }}



    </div>



@endif







@if(session('success'))



    <div class="alert alert-success">



        <i class="fas fa-check-circle mr-1"></i>



        {{ session('success') }}



    </div>



@endif







<div class="card card-primary">







    <div class="card-header">



        <h3 class="card-title">



            Dados da Reunião / Treinamento



        </h3>



    </div>







    @if($solicitacao->status === 'pre_solicitada')



        <form method="POST" action="{{ route('reserva-salas.update', $solicitacao->id) }}" id="formReserva">



            @csrf



            @method('PUT')



    @else



        <form>



    @endif







        <div class="card-body">







            {{-- Data da solicitação --}}



            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="data_solicitacao">



                            Data da solicitação



                        </label>



                        <input



                            type="text"



                            class="form-control"



                            id="data_solicitacao"



                            value="{{ optional($solicitacao->created_at)->format('d/m/Y H:i') ?? now()->format('d/m/Y H:i') }}"



                            readonly



                        >



                    </div>



                </div>







                {{-- Data da reunião --}}



                <div class="col-md-4">



                    <div class="form-group">



                        <label for="data_reuniao">



                            Data da reunião @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input



                                type="date"



                                class="form-control"



                                name="data_reuniao"



                                id="data_reuniao"



                                value="{{ old('data_reuniao', optional($solicitacao->data_reuniao)->format('Y-m-d')) }}"



                                min="{{ now()->format('Y-m-d') }}"



                                required



                            >



                            <small class="form-text text-muted">



                                A disponibilidade será verificada após a escolha da data.



                            </small>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ optional($solicitacao->data_reuniao)->format('d/m/Y') }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>







                {{-- Quantidade --}}



                <div class="col-md-4">



                    <div class="form-group">



                        <label for="quantidade_pessoas">



                            Quantidade de pessoas @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input



                                type="number"



                                class="form-control"



                                name="quantidade_pessoas"



                                id="quantidade_pessoas"



                                min="1"



                                value="{{ old('quantidade_pessoas', $solicitacao->quantidade_pessoas) }}"



                                required



                            >



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->quantidade_pessoas }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>







            </div>











            {{-- Horários --}}



            <div class="row">







                <div class="col-md-3">



                    <div class="form-group">



                        <label for="hora_inicio">



                            Horário inicial @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select



                                class="form-control"



                                name="hora_inicio"



                                id="hora_inicio"



                                required



                            >



                                <option value="">Selecione</option>



                                @for ($hora = 6; $hora <= 20; $hora++)



                                    @for ($minuto = 0; $minuto < 60; $minuto += 30)



                                        @php



                                            $horario = sprintf('%02d:%02d', $hora, $minuto);



                                        @endphp



                                        @if ($horario <= '20:00')



                                            <option value="{{ $horario }}" {{ old('hora_inicio', substr($solicitacao->hora_inicio, 0, 5)) === $horario ? 'selected' : '' }}>



                                                {{ $horario }}



                                            </option>



                                        @endif



                                    @endfor



                                @endfor



                            </select>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ substr($solicitacao->hora_inicio, 0, 5) }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>











                <div class="col-md-3">



                    <div class="form-group">



                        <label for="hora_fim">



                            Horário final @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select



                                class="form-control"



                                name="hora_fim"



                                id="hora_fim"



                                required



                            >



                                <option value="">Selecione</option>



                                @for ($hora = 6; $hora <= 20; $hora++)



                                    @for ($minuto = 0; $minuto < 60; $minuto += 30)



                                        @php



                                            $horario = sprintf('%02d:%02d', $hora, $minuto);



                                        @endphp



                                        @if ($horario <= '20:00')



                                            <option value="{{ $horario }}" {{ old('hora_fim', substr($solicitacao->hora_fim, 0, 5)) === $horario ? 'selected' : '' }}>



                                                {{ $horario }}



                                            </option>



                                        @endif



                                    @endfor



                                @endfor



                            </select>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ substr($solicitacao->hora_fim, 0, 5) }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>











                <div class="col-md-6">



                    <div class="form-group">



                        <label for="tema_reuniao">



                            Tema da Reunião / Treinamento @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input



                                type="text"



                                class="form-control"



                                name="tema_reuniao"



                                id="tema_reuniao"



                                maxlength="255"



                                value="{{ old('tema_reuniao', $solicitacao->tema_reuniao) }}"



                                required



                            >



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->tema_reuniao }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>







            </div>











            {{-- Local + Responsável --}}



            <div class="row reserva-row-destaque">







                <div class="col-md-6">



                    <div class="reserva-campo-moderno">



                        <div class="reserva-campo-icone">



                            <i class="fas fa-map-marker-alt"></i>



                        </div>



                        <div class="reserva-campo-conteudo">



                            <label for="local">



                                Local @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                            </label>







                            @if($solicitacao->status === 'pre_solicitada')



                                <select



                                    class="form-control"



                                    name="local"



                                    id="local"



                                    required



                                >



                                    <option value="">Selecione</option>



                                    <option value="sala_cta" {{ old('local', $solicitacao->local) === 'sala_cta' ? 'selected' : '' }}>



                                        Sala de Reunião CTA



                                    </option>



                                    <option value="sala_alinhamento_interno_cta" {{ old('local', $solicitacao->local) === 'sala_alinhamento_interno_cta' ? 'selected' : '' }}>



                                        Sala de Alinhamento Interno - CTA



                                    </option>



                                    <option value="sala_area_tecnica" {{ old('local', $solicitacao->local) === 'sala_area_tecnica' ? 'selected' : '' }}>



                                        Sala Área Técnica



                                    </option>



                                    <option value="externo" {{ old('local', $solicitacao->local) === 'externo' ? 'selected' : '' }}>



                                        Externo



                                    </option>



                                </select>



                            @else



                                <input



                                    type="text"



                                    class="form-control"



                                    value="{{ $solicitacao->local === 'sala_cta' ? 'Sala de Reunião CTA' : ($solicitacao->local === 'sala_alinhamento_interno_cta' ? 'Sala de Alinhamento Interno - CTA' : ($solicitacao->local === 'sala_area_tecnica' ? 'Sala Área Técnica' : ($solicitacao->local === 'externo' ? 'Externo' : $solicitacao->local))) }}"



                                    readonly



                                >



                            @endif



                        </div>



                    </div>



                </div>







                <div class="col-md-6">



                    <div class="reserva-campo-moderno">



                        <div class="reserva-campo-icone">



                            <i class="fas fa-user"></i>



                        </div>



                        <div class="reserva-campo-conteudo">



                            <label for="responsavel_reuniao">



                                Responsável pela reunião @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                            </label>







                            @if($solicitacao->status === 'pre_solicitada')



                                <input



                                    type="text"



                                    class="form-control"



                                    name="responsavel_reuniao"



                                    id="responsavel_reuniao"



                                    maxlength="255"



                                    value="{{ old('responsavel_reuniao', $solicitacao->responsavel_reuniao) }}"



                                    required



                                >



                            @else



                                <input



                                    type="text"



                                    class="form-control"



                                    value="{{ $solicitacao->responsavel_reuniao }}"



                                    readonly



                                >



                            @endif



                        </div>



                    </div>



                </div>







            </div>







            {{-- Local externo --}}



            <div class="row" id="campo_local_externo" style="{{ old('local', $solicitacao->local) === 'externo' ? '' : 'display: none;' }}">



                <div class="col-md-6">



                    <div class="form-group">



                        <label for="local_externo">



                            Informe o local externo @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input



                                type="text"



                                class="form-control"



                                name="local_externo"



                                id="local_externo"



                                maxlength="255"



                                value="{{ old('local_externo', $solicitacao->local_externo) }}"



                            >



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->local_externo }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>



            </div>











            {{-- DISPONIBILIDADE DAS SALAS (Visível apenas em edição ou se necessário) --}}



            @if($solicitacao->status === 'pre_solicitada')



                <div class="reserva-aviso-ocupacao-sala">



                    <div class="reserva-aviso-ocupacao-titulo">



                        <span class="reserva-aviso-ocupacao-icone">⚠️</span>



                        <strong>Atenção à ocupação da sala:</strong>



                    </div>



                    <div class="reserva-aviso-ocupacao-texto">



                        Devido a uma regra do sistema para permitir agendamentos em sequência, os últimos 30 minutos de uma reserva não aparecem bloqueados na grade.<br>



                        <span>(Ex: Uma reunião agendada até as 11h deixará o espaço de 10h30 às 11h visualmente "livre", mas a sala estará ocupada e só poderá ser utilizada a partir das 11h).</span>



                    </div>



                </div>







                <div id="disponibilidade_salas" class="mt-1 mb-3" style="display: none;">



                    <div class="border rounded p-2 bg-light">



                        <div class="small font-weight-bold mb-2">



                            <i class="fas fa-calendar-alt"></i>



                            Disponibilidade da sala



                        </div>



                        <div id="grade_disponibilidade" class="d-flex flex-wrap" style="gap: 4px;"></div>



                        <div class="small text-muted mt-2">



                            <span class="mr-2"><span class="badge badge-success">Livre</span></span>



                            <span class="mr-2"><span class="badge badge-warning">Pré-solicitado</span></span>



                            <span><span class="badge badge-danger">Agendado</span></span>



                        </div>



                    </div>



                </div>



            @endif











            <hr>











            <h5 class="mb-3">



                <i class="fas fa-coffee"></i>



                Estrutura e Coffee Break



            </h5>







            <div class="alert alert-info reserva-info-coffee mb-3">



                <div class="font-weight-bold mb-1">



                    <i class="fas fa-info-circle mr-1"></i>



                    Opções de Coffee Break



                </div>



                <div><strong>1. Sem café</strong></div>



                <div><strong>2. Só café</strong> <span class="text-muted">(água e café)</span></div>



                <div><strong>3. Café e acompanhamentos</strong> <span class="text-muted">(água, suco, chá, bolacha de água e sal, bolacha de maisena/maria, cookies, manteiga, geleias, requeijão)</span></div>



                <div><strong>4. Café diferenciado/especial</strong> <span class="text-muted">(pedidos externos, como itens de padaria, exigem aprovação prévia da Gestão.)</span></div>



            </div>











            {{-- Café --}}



            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="cafe">



                            Solicitação de café @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select



                                class="form-control"



                                name="cafe"



                                id="cafe"



                                required



                            >



                                <option value="sem_cafe" {{ old('cafe', $solicitacao->cafe) === 'sem_cafe' ? 'selected' : '' }}>Sem café</option>



                                <option value="so_cafe" {{ old('cafe', $solicitacao->cafe) === 'so_cafe' ? 'selected' : '' }}>Só café</option>



                                <option value="cafe_acompanhamento" {{ old('cafe', $solicitacao->cafe) === 'cafe_acompanhamento' ? 'selected' : '' }}>Café e acompanhamento</option>



                                <option value="cafe_diferenciado" {{ old('cafe', $solicitacao->cafe) === 'cafe_diferenciado' ? 'selected' : '' }}>Café diferenciado</option>



                            </select>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->cafe === 'sem_cafe' ? 'Sem café' : ($solicitacao->cafe === 'so_cafe' ? 'Só café' : ($solicitacao->cafe === 'cafe_acompanhamento' ? 'Café e acompanhamento' : ($solicitacao->cafe === 'cafe_diferenciado' ? 'Café diferenciado' : $solicitacao->cafe))) }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>











                {{-- TNT --}}



                <div class="col-md-4">



                    <div class="form-group">



                        <label for="toalha_tnt">



                            Necessário toalha ou TNT? @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select



                                class="form-control"



                                name="toalha_tnt"



                                id="toalha_tnt"



                                required



                            >



                                <option value="0" {{ old('toalha_tnt', $solicitacao->toalha_tnt) == '0' ? 'selected' : '' }}>Não</option>



                                <option value="toalha" {{ old('toalha_tnt', $solicitacao->toalha_tnt) == 'toalha' ? 'selected' : '' }}>Toalha</option>

                                <option value="tnt" {{ old('toalha_tnt', $solicitacao->toalha_tnt) == 'tnt' ? 'selected' : '' }}>TNT</option>



                            </select>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->toalha_tnt === 'toalha' ? 'Toalha' : ($solicitacao->toalha_tnt === 'tnt' ? 'TNT' : 'Não') }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>











                {{-- Copeira --}}



                <div class="col-md-4">



                    <div class="form-group">



                        <label for="necessario_copa">



                            Necessário copeira? @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select



                                class="form-control"



                                name="necessario_copa"



                                id="necessario_copa"



                                required



                            >



                                <option value="0" {{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') == '0' ? 'selected' : '' }}>Não</option>



                                <option value="1" {{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') == '1' ? 'selected' : '' }}>Sim</option>



                            </select>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->necessario_copa ? 'Sim' : 'Não' }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>







            </div>











            <hr>











            <h5 class="mb-3">



                <i class="fas fa-bus"></i>



                Transporte



            </h5>











            {{-- Transporte --}}



            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="necessario_transporte">



                            Necessário transporte? @if($solicitacao->status === 'pre_solicitada')<span class="text-danger">*</span>@endif



                        </label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select



                                class="form-control"



                                name="necessario_transporte"



                                id="necessario_transporte"



                                required



                            >



                                <option value="0" {{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') == '0' ? 'selected' : '' }}>Não</option>



                                <option value="1" {{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') == '1' ? 'selected' : '' }}>Sim</option>



                            </select>



                        @else



                            <input



                                type="text"



                                class="form-control"



                                value="{{ $solicitacao->necessario_transporte ? 'Sim' : 'Não' }}"



                                readonly



                            >



                        @endif



                    </div>



                </div>







            </div>











            {{-- Dados do transporte --}}



            <div id="dados_transporte" style="{{ old('necessario_transporte', $solicitacao->necessario_transporte) ? '' : 'display: none;' }}">







                <div class="alert alert-info">



                    <i class="fas fa-info-circle"></i>



                    O horário de saída do transporte deverá ocorrer antes do início da reunião. A disponibilidade será verificada para a data selecionada.



                </div>







                <div class="row">







                    <div class="col-md-4">



                        <div class="form-group">



                            <label for="hora_saida_transporte">



                                Horário de saída do transporte



                            </label>







                            @if($solicitacao->status === 'pre_solicitada')



                                <select



                                    class="form-control"



                                    name="hora_saida_transporte"



                                    id="hora_saida_transporte"



                                >



                                    <option value="">Selecione</option>



                                    @for ($hora = 6; $hora <= 20; $hora++)



                                        @for ($minuto = 0; $minuto < 60; $minuto += 30)



                                            @php



                                                $horario = sprintf('%02d:%02d', $hora, $minuto);



                                            @endphp



                                            @if ($horario <= '20:00')



                                                <option value="{{ $horario }}" {{ old('hora_saida_transporte', $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '') === $horario ? 'selected' : '' }}>



                                                    {{ $horario }}



                                                </option>



                                            @endif



                                        @endfor



                                    @endfor



                                </select>



                            @else



                                <input



                                    type="text"



                                    class="form-control"



                                    value="{{ $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '-' }}"



                                    readonly



                                >



                            @endif



                        </div>



                    </div>











                    <div class="col-md-4">



                        <div class="form-group">



                            <label for="hora_retorno_transporte">



                                Horário de retorno do transporte



                            </label>







                            @if($solicitacao->status === 'pre_solicitada')



                                <select



                                    class="form-control"



                                    name="hora_retorno_transporte"



                                    id="hora_retorno_transporte"



                                >



                                    <option value="">Selecione</option>



                                    @for ($hora = 6; $hora <= 20; $hora++)



                                        @for ($minuto = 0; $minuto < 60; $minuto += 30)



                                            @php



                                                $horario = sprintf('%02d:%02d', $hora, $minuto);



                                            @endphp



                                            @if ($horario <= '20:00')



                                                <option value="{{ $horario }}" {{ old('hora_retorno_transporte', $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '') === $horario ? 'selected' : '' }}>



                                                    {{ $horario }}



                                                </option>



                                            @endif



                                        @endfor



                                    @endfor



                                </select>



                            @else



                                <input



                                    type="text"



                                    class="form-control"



                                    value="{{ $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '-' }}"



                                    readonly



                                >



                            @endif



                        </div>



                    </div>







                </div>







            </div>











        </div>











        <div



            id="mensagem_horario_indisponivel"



            class="alert alert-danger mx-3 mb-3"



            style="display: none;"



        >



            <i class="fas fa-ban mr-1"></i>



            <strong>Horário indisponível.</strong>



            A sala selecionada já possui uma reserva neste período. Escolha outro horário.



        </div>







        <div



            id="mensagem_horario_transporte"



            class="alert alert-danger mx-3 mb-3"



            style="display: none;"



        >



            <i class="fas fa-ban mr-1"></i>



            <strong>Horário de transporte inválido.</strong>



            A saída do transporte deve ocorrer 30 minutos antes do início da reunião e o retorno deve ser igual ou posterior ao término da reunião.



        </div>







        <div class="card-footer">



            <a href="{{ route('reserva-salas.index') }}" class="btn btn-secondary">



                <i class="fas fa-arrow-left mr-1"></i>



                Voltar



            </a>







            @if($solicitacao->status === 'pre_solicitada')



                <button type="submit" id="btnSolicitar" class="btn btn-primary">



                    <i class="fas fa-save mr-1"></i>



                    Salvar Alterações



                </button>



            @endif



        </div>







    </form>







</div>







@stop











@section('css')



<style>



/* ==========================================================



   PADRÃO VISUAL SIS20 — RESERVA DE SALAS (SHOW/EDIT)



   ========================================================== */







.content-wrapper {



    background: #f8fafc;



}







.content-header {



    padding: 8px 18px 10px !important;



    margin-bottom: 8px;



    background: #fff;



    border-bottom: 1px solid #dbe4ee;



}







.content {



    padding: 0 18px 18px;



    font-size: 12.5px;



    color: #334155;



}







/* CABEÇALHO */



.reserva-topo {



    display: flex;



    align-items: center;



    justify-content: space-between;



    gap: 14px;



}







.reserva-topo-titulo {



    display: flex;



    align-items: center;



    gap: 10px;



    min-width: 0;



}







.reserva-topo-icone {



    width: 40px;



    height: 40px;



    flex: 0 0 40px;



    display: flex;



    align-items: center;



    justify-content: center;



    border-radius: 8px;



    background: #e8f2ff;



    color: #0d6efd;



    font-size: 18px;



}







.reserva-topo h1 {



    margin: 0;



    color: #172554;



    font-size: 24px;



    line-height: 1.2;



    font-weight: 700;



}







.reserva-topo small {



    display: block;



    margin-top: 2px;



    color: #64748b;



    font-size: 12px;



    line-height: 1.4;



}







.reserva-aviso-prazo {



    display: inline-block;



    margin-top: 5px;



    padding: 4px 8px;



    border: 1px solid #fde68a;



    border-radius: 5px;



    background: #fffbeb;



    color: #92400e;



    font-size: 11px;



    line-height: 1.35;



}







.reserva-topo-direita {



    display: flex;



    align-items: center;



    gap: 12px;



    flex-shrink: 0;



}







.reserva-breadcrumb {



    display: flex;



    align-items: center;



    gap: 7px;



    color: #64748b;



    font-size: 11px;



    white-space: nowrap;



}







.reserva-breadcrumb i {



    color: #0d6efd;



    font-size: 10px;



}







.reserva-voltar-topo {



    min-height: 36px;



    padding: 7px 13px;



    border-radius: 6px;



    font-size: 12px;



    font-weight: 700;



}







/* ALERTAS */



.content > .alert {



    margin-bottom: 8px;



    padding: 8px 10px;



    border-radius: 6px;



    font-size: 12px;



    line-height: 1.4;



}







/* CARD PRINCIPAL */



.content > .card.card-primary {



    margin-bottom: 0;



    border: 1px solid #dbe4ee !important;



    border-radius: 8px !important;



    background: #fff;



    box-shadow: 0 2px 10px rgba(15, 23, 42, .05) !important;



    overflow: hidden;



}







.content > .card.card-primary > .card-header {



    min-height: 44px;



    padding: 9px 14px !important;



    display: flex;



    align-items: center;



    background: linear-gradient(90deg, #0d6efd, #1769c2) !important;



    border: 0 !important;



}







.content > .card.card-primary > .card-header .card-title {



    margin: 0 !important;



    color: #fff !important;



    font-size: 15px;



    line-height: 1.25;



    font-weight: 700;



}







.content > .card.card-primary > form > .card-body {



    padding: 12px 14px !important;



}







/* GRID / CAMPOS */



.row {



    margin-left: -5px;



    margin-right: -5px;



}







.row > [class*="col-"] {



    padding-left: 5px;



    padding-right: 5px;



}







.form-group {



    margin-bottom: 8px;



}







.form-group label {



    display: block;



    margin-bottom: 4px;



    color: #334155;



    font-size: 12px;



    line-height: 1.3;



    font-weight: 700;



}







.form-control {



    height: 36px;



    min-height: 36px;



    padding: 6px 9px;



    border: 1px solid #cbd7e3;



    border-radius: 6px;



    background: #fff;



    color: #1e293b;



    font-size: 12px;



    line-height: 1.4;



    box-shadow: none !important;



}







select.form-control {



    padding-right: 28px;



}







.form-control:focus {



    border-color: #0d6efd;



    box-shadow: 0 0 0 2px rgba(13, 110, 253, .08) !important;



}







.form-control[readonly] {



    background: #f1f5f9;



    color: #64748b;



}







.form-text,



.form-group small {



    margin-top: 3px;



    color: #64748b !important;



    font-size: 11px;



    line-height: 1.35;



}







/* BLOCO LOCAL + RESPONSÁVEL */



.reserva-row-destaque {



    margin-top: 1px;



    margin-bottom: 3px;



    padding: 7px 5px 2px;



    border: 1px solid #e2e8f0;



    border-radius: 8px;



    background: linear-gradient(135deg, #f8fbff 0%, #ffffff 100%);



}







.reserva-campo-moderno {



    display: flex;



    align-items: flex-start;



    gap: 8px;



    padding: 3px 2px;



}







.reserva-campo-icone {



    width: 27px;



    height: 27px;



    flex: 0 0 27px;



    display: flex;



    align-items: center;



    justify-content: center;



    margin-top: 20px;



    border-radius: 6px;



    background: #eaf3ff;



    color: #0d6efd;



    font-size: 11px;



}







.reserva-campo-conteudo {



    flex: 1;



    min-width: 0;



}







.reserva-campo-conteudo .form-group {



    margin-bottom: 0;



}







/* SEÇÕES */



.content > .card.card-primary h5 {



    min-height: 38px;



    display: flex;



    align-items: center;



    margin: 8px 0 9px !important;



    padding: 7px 10px;



    border: 1px solid #dbe4ee;



    border-radius: 6px;



    background: #f0fdf4;



    color: #15803d;



    font-size: 15px;



    line-height: 1.25;



    font-weight: 700;



}







.content > .card.card-primary h5 i {



    width: 24px;



    margin-right: 6px;



    text-align: center;



    font-size: 13px;



}







.content > .card.card-primary h5:has(.fa-bus) {



    background: #f5f3ff;



    color: #5b45c7;



}







.content > .card.card-primary hr {



    margin: 4px 0 8px;



    border: 0;



    border-top: 1px solid #e2e8f0;



}







/* AVISO DE OCUPAÇÃO DA SALA */



.reserva-aviso-ocupacao-sala {



    margin: 6px 0 8px;



    padding: 8px 10px;



    border: 1px solid #fde68a;



    border-radius: 6px;



    background: #fffbeb;



    color: #78350f;



    font-size: 11px;



    line-height: 1.45;



}







.reserva-aviso-ocupacao-titulo {



    display: flex;



    align-items: center;



    gap: 5px;



    margin-bottom: 2px;



    font-size: 12px;



}







.reserva-aviso-ocupacao-icone {



    font-size: 13px;



    line-height: 1;



}







.reserva-aviso-ocupacao-texto {



    padding-left: 18px;



}







.reserva-aviso-ocupacao-texto span {



    color: #92400e;



}







/* DISPONIBILIDADE */



#disponibilidade_salas {



    margin: 0 0 8px !important;



}







#disponibilidade_salas > .border {



    padding: 8px 10px !important;



    border-color: #dbe4ee !important;



    border-radius: 6px !important;



    background: #f8fafc !important;



}







#grade_disponibilidade .badge {



    padding: 4px 6px !important;



    border-radius: 4px;



    font-size: 11px !important;



    font-weight: 700;



}







/* INFORMAÇÕES DE COFFEE BREAK */



.reserva-info-coffee {



    margin-top: -2px;



    padding: 8px 10px;



    border: 1px solid #bfdbfe;



    border-radius: 6px;



    background: #eff6ff;



    color: #334155;



    font-size: 11px;



    line-height: 1.45;



}







.reserva-info-coffee .font-weight-bold {



    color: #1d4ed8;



    font-size: 12px;



}







/* TRANSPORTE */



#dados_transporte {



    margin-top: 2px;



    padding: 9px 10px;



    border: 1px solid #dbe4ee;



    border-radius: 6px;



    background: #f8fafc;



}







#dados_transporte .alert {



    margin-bottom: 8px;



    padding: 7px 9px;



    border-radius: 5px;



    font-size: 11px;



    line-height: 1.4;



}







/* RODAPÉ */



.content > .card.card-primary > form > .card-footer {



    min-height: 56px;



    display: flex;



    align-items: center;



    justify-content: flex-end;



    gap: 6px;



    padding: 9px 14px !important;



    background: #f8fafc;



    border-top: 1px solid #dbe4ee;



}







.content > .card.card-primary > form > .card-footer .btn {



    min-height: 36px;



    padding: 7px 14px;



    border-radius: 6px;



    font-size: 12px;



    line-height: 1.4;



    font-weight: 700;



}







.content > .card.card-primary > form > .card-footer .btn i {



    font-size: 13px;



}







.content > .card.card-primary > form > .card-footer .btn-primary {



    background: #0d6efd;



    border-color: #0d6efd;



}







@media (max-width: 768px) {



    .reserva-topo {



        display: block;



    }



    .reserva-topo-direita {



        display: block;



        margin-top: 8px;



    }



    .reserva-voltar-topo {



        width: 100%;



    }



}



</style>



@stop







@section('js')



@if($solicitacao->status === 'pre_solicitada')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>



$(document).ready(function () {



    const dataHoje = '{{ now()->format('Y-m-d') }}';



    $('#data_reuniao').attr('min', dataHoje);



    let horarioIndisponivel = false;







    function horaParaMinutos(hora) {



        if (!hora) return null;



        const partes = String(hora).substring(0, 5).split(':');



        return parseInt(partes[0], 10) * 60 + parseInt(partes[1], 10);



    }







    function atualizarHorariosFinais(mostrarAlerta = false) {



        const horaInicio = horaParaMinutos($('#hora_inicio').val());



        const $horaFim =$('#hora_fim');



        const horaFimAtual = horaParaMinutos($horaFim.val());







        $horaFim.find('option').each(function () {



            const valor = $(this).val();



            if (!valor) {



                $(this).prop('disabled', false).show();



                return;



            }



            const minutos = horaParaMinutos(valor);



            const invalido = horaInicio !== null && minutos !== null && minutos <= horaInicio;



            $(this).prop('disabled', invalido);



            if (invalido && $(this).is(':selected')) {$horaFim.val('');



            }



        });







        if (mostrarAlerta && horaInicio !== null && horaFimAtual !== null && horaFimAtual <= horaInicio) {



            $horaFim.val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'O horário final deve ser posterior ao horário inicial.',



                confirmButtonText: 'Entendi',



                confirmButtonColor: '#0d6efd'



            });



        }



    }







    function consultarDisponibilidadeSalas() {



        const data = $('#data_reuniao').val();



        const local = $('#local').val();



        horarioIndisponivel = false;



        $('#mensagem_horario_indisponivel').hide();







        if (!data || !local || local === 'externo') {



            $('#disponibilidade_salas').hide();



            return;



        }







        $('#disponibilidade_salas').show();



        $('#grade_disponibilidade').html('<span class="small text-muted"><i class="fas fa-spinner fa-spin"></i> Consultando...</span>');







        $.ajax({



            url: '{{ route('reserva-salas.disponibilidade') }}',



            type: 'GET',



            data: { data: data },



            success: function (response) {



                const reservas = response.reservas || [];



                let html = '';







                for (let minutos = 360; minutos < 1200; minutos += 30) {



                    const horaInicio = String(Math.floor(minutos / 60)).padStart(2, '0') + ':' + String(minutos % 60).padStart(2, '0');



                    const proximo = minutos + 30;



                    const horaFim = String(Math.floor(proximo / 60)).padStart(2, '0') + ':' + String(proximo % 60).padStart(2, '0');







                    const reserva = reservas.find(function (item) {



                        if (String(item.local || '').trim().toLowerCase() !== String(local || '').trim().toLowerCase()) return false;



                        // Ignorar a própria reserva atual durante a edição



                        if (item.id == {{ $solicitacao->id }}) return false;







                        const inicioReserva = String(item.hora_inicio).substring(0, 5);



                        const fimReserva = String(item.hora_fim).substring(0, 5);



                        return horaInicio < fimReserva && horaFim > inicioReserva;



                    });







                    let classe = 'success';



                    let titulo = 'Livre';







                    if (reserva) {



                        const status = String(reserva.status || '').trim().toLowerCase();



                        if (status === 'pre_solicitada') {



                            classe = 'warning';



                            titulo = 'Pré-solicitado';



                        } else if (status === 'agendado' || status === 'agendada') {



                            classe = 'danger';



                            titulo = 'Agendado';



                        }



                    }







                    html += `<span class="badge badge-${classe}" style="font-size: 11px; padding: 5px 7px; cursor: default;" title="${titulo}">${horaInicio}</span>`;



                }







                $('#grade_disponibilidade').html(html);



            },



            error: function () {



                $('#grade_disponibilidade').html('<span class="small text-danger">Não foi possível consultar a disponibilidade.</span>');



            }



        });



    }







    $('#local').on('change', function () {



        if ($(this).val() === 'externo') {$('#campo_local_externo').show();



            $('#local_externo').prop('required', true);



        } else {



            $('#campo_local_externo').hide();



            $('#local_externo').prop('required', false).val('');



        }



        consultarDisponibilidadeSalas();



    });







    $('#necessario_transporte').on('change', function () {



        if ($(this).val() === '1') {

            $('#dados_transporte').show();



            $('#hora_saida_transporte, #hora_retorno_transporte').prop('required', true);



        } else {



            $('#dados_transporte').hide();



            $('#hora_saida_transporte, #hora_retorno_transporte').prop('required', false).val('');



        }



        $('#mensagem_horario_transporte').hide();



    });



    $('#hora_saida_transporte, #hora_retorno_transporte').on('change', function () {

        $('#mensagem_horario_transporte').hide();

    });



    $('#formReserva').on('submit', function (event) {

        if ($('#necessario_transporte').val() === '1') {

            const horaInicio = horaParaMinutos($('#hora_inicio').val());

            const horaFim = horaParaMinutos($('#hora_fim').val());

            const horaSaidaTransporte = horaParaMinutos($('#hora_saida_transporte').val());

            const horaRetornoTransporte = horaParaMinutos($('#hora_retorno_transporte').val());



            if (

                horaInicio !== null &&

                horaSaidaTransporte !== null &&

                horaSaidaTransporte !== (horaInicio - 30)

            ) {

                event.preventDefault();

                $('#mensagem_horario_transporte').show();

                return false;

            }



            if (

                horaFim !== null &&

                horaRetornoTransporte !== null &&

                horaRetornoTransporte < horaFim

            ) {

                event.preventDefault();

                $('#mensagem_horario_transporte').show();

                return false;

            }

        }

    });







    $('#data_reuniao, #hora_inicio, #hora_fim').on('change', function () {



        if ($(this).attr('id') === 'hora_inicio' ||$(this).attr('id') === 'hora_fim') {



            atualizarHorariosFinais(true);



        }



        consultarDisponibilidadeSalas();



    });







    atualizarHorariosFinais(false);
 


    consultarDisponibilidadeSalas();



});



</script>



@endif



@stop