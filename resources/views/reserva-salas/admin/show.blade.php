@extends('adminlte::page')







@section('title', 'Solicitação de Reserva de Sala')







@section('content_header')



    <div class="sis20-page-header">



        <div class="sis20-page-heading">



            <span class="sis20-page-icon">&#x20;



                <i class="fas fa-door-open"></i>



            </span>



            <div>



                <h1>Solicitação de Reserva de Sala</h1>



                <small>Detalhamento, agendamento e administração da solicitação.</small>



            </div>



        </div>



    </div>



@stop











@section('css')



<style>



    .sis20-page-header {



        display: flex;



        align-items: center;



        justify-content: space-between;



        margin-bottom: 12px;



    }







    .sis20-page-heading {



        display: flex;



        align-items: center;



        gap: 10px;



    }







    .sis20-page-icon {



        width: 40px;



        height: 40px;



        border-radius: 8px;



        display: inline-flex;



        align-items: center;



        justify-content: center;



        background: #eaf2ff;



        color: #0d6efd;



        font-size: 17px;



        flex: 0 0 40px;



    }







    .sis20-page-header h1 {



        margin: 0;



        color: #172554;



        font-size: 24px;



        font-weight: 700;



        line-height: 1.2;



    }







    .sis20-page-header small {



        display: block;



        margin-top: 2px;



        color: #64748b;



        font-size: 12px;



        line-height: 1.4;



    }







    .content-wrapper .content {



        font-size: 12.5px;



    }







    .sis20-page-header + .content {



        padding-top: 0;



    }







    .card {



        border: 1px solid #dbe4ee;



        border-radius: 9px;



        box-shadow: 0 2px 8px rgba(15, 23, 42, .05);



        overflow: hidden;



        margin-bottom: 12px;



    }







    .card-header {



        min-height: 50px;



        padding: 10px 14px;



        display: flex;



        align-items: center;



        justify-content: space-between;



        background: linear-gradient(135deg, #f8fafc, #eef4f9);



        border-bottom: 1px solid #e0e7ef;



    }







    .card-title {



        margin: 0;



        color: #172554;



        font-size: 15px;



        font-weight: 700;



        line-height: 1.25;



    }







    .card-tools .badge {



        font-size: 11px;



        font-weight: 700;



        padding: 5px 9px;



        border-radius: 5px;



    }







    .card-body {



        padding: 14px;



    }







    .card-footer {



        padding: 10px 14px;



        display: flex;



        align-items: center;



        justify-content: flex-end;



        gap: 8px;



        background: #f8fafc;



        border-top: 1px solid #e0e7ef;



    }







    .card-body h5 {



        display: flex;



        align-items: center;



        gap: 7px;



        margin: 14px 0 10px;



        padding-bottom: 7px;



        color: #173b68;



        border-bottom: 1px solid #e5ebf2;



        font-size: 15px;



        font-weight: 700;



        line-height: 1.25;



    }







    .card-body h5:first-child {



        margin-top: 0;



    }







    .card-body h5 i {



        width: 20px;



        text-align: center;



        color: #0d6efd;



        font-size: 13px;



    }







    .card-body hr {



        margin: 14px 0;



        border-top: 1px solid #e5ebf2;



    }







    .form-group {



        margin-bottom: 10px;



    }







    .form-group label,



    .card-body label {



        display: block;



        margin-bottom: 4px;



        color: #334155;



        font-size: 12px;



        font-weight: 700;



        line-height: 1.3;



    }







    .form-control,



    .custom-select {



        min-height: 38px;



        height: 38px;



        padding: 7px 10px;



        border: 1px solid #cbd7e3;



        border-radius: 6px;



        color: #1e293b;



        background-color: #fff;



        font-size: 12px;



        line-height: 1.4;



        box-shadow: none;



    }







    textarea.form-control {



        height: auto;



        min-height: 78px;



        resize: vertical;



    }







    .form-control.bg-light {



        display: flex;



        align-items: center;



        min-height: 38px;



        height: auto;



        background: #f8fafc !important;



        border-color: #dbe4ee;



        color: #334155;



    }







    .form-control:focus,



    .custom-select:focus {



        border-color: #86b7fe;



        box-shadow: 0 0 0 .12rem rgba(13, 110, 253, .10);



    }







    .form-text,



    .text-muted {



        color: #64748b !important;



        font-size: 11px;



    }







    .alert {



        margin-bottom: 10px;



        padding: 9px 12px;



        border-radius: 7px;



        font-size: 12px;



        line-height: 1.4;



    }







    .alert ul {



        padding-left: 18px;



    }







    #dados_transporte .alert {



        margin-bottom: 10px;



    }







    .btn {



        min-height: 36px;



        padding: 7px 14px;



        border-radius: 6px;



        font-size: 12px;



        font-weight: 700;



        line-height: 1.4;



    }







    .btn i {



        margin-right: 5px;



        font-size: 13px;



    }







    .modal-content {



        border: 0;



        border-radius: 9px;



        overflow: hidden;



        box-shadow: 0 12px 35px rgba(15, 23, 42, .18);



    }







    .modal-header {



        min-height: 50px;



        padding: 10px 14px;



        border-bottom: 1px solid rgba(255,255,255,.12);



    }







    .modal-title {



        font-size: 15px;



        font-weight: 700;



    }







    .modal-body {



        padding: 14px;



        font-size: 12px;



    }







    .modal-footer {



        padding: 10px 14px;



        gap: 8px;



        border-top: 1px solid #e0e7ef;



    }







    .modal-footer .btn {



        margin: 0;



    }







    @media (max-width: 767.98px) {



        .sis20-page-header {



            align-items: flex-start;



        }







        .sis20-page-heading {



            align-items: flex-start;



        }







        .sis20-page-header h1 {



            font-size: 21px;



        }







        .sis20-page-icon {



            width: 36px;



            height: 36px;



            flex-basis: 36px;



            font-size: 15px;



        }







        .card-body {



            padding: 11px;



        }







        .card-header,



        .card-footer {



            padding: 10px 11px;



        }







        .card-footer {



            flex-direction: column;



            align-items: stretch;



        }







        .card-footer .btn {



            width: 100%;



        }







        .modal-dialog {



            margin: 10px;



        }







        .modal-footer {



            flex-direction: column-reverse;



            align-items: stretch;



        }







        .modal-footer .btn {



            width: 100%;



        }



    }



</style>



@stop







@section('content')







    @if(session('success'))



        <div class="alert alert-success">



            <i class="fas fa-check-circle"></i>



            {{ session('success') }}



        </div>



    @endif







    @if(session('error'))



        <div class="alert alert-danger">



            <i class="fas fa-exclamation-triangle"></i>



            {{ session('error') }}



        </div>



    @endif







    @if($errors->any())



        <div class="alert alert-danger">



            <i class="fas fa-exclamation-triangle"></i>



            <strong>Verifique os dados:</strong>



            <ul class="mb-0">



                @foreach($errors->all() as $error)



                    <li>{{ $error }}</li>



                @endforeach



            </ul>



        </div>



    @endif







    @if($solicitacao->status === 'pre_solicitada')



        <form method="POST"



              action="{{ route('reserva-salas.admin.agendar', $solicitacao->id) }}"



              id="formAgendarReserva">



            @csrf



    @endif







    <div class="card">







        <div class="card-header">



            <h3 class="card-title">Dados da Solicitação</h3>







            <div class="card-tools">



                @if($solicitacao->status === 'pre_solicitada')



                    <span class="badge badge-warning">Pré-solicitada</span>



                @elseif($solicitacao->status === 'agendado')



                    <span class="badge badge-success">Agendada</span>



                @elseif($solicitacao->status === 'cancelada')



                    <span class="badge badge-danger">Cancelada</span>



                @else



                    <span class="badge badge-secondary">{{ $solicitacao->status }}</span>



                @endif



            </div>



        </div>







        <div class="card-body">







            <h5>



                <i class="fas fa-calendar-alt"></i>



                Dados da Reunião



            </h5>







            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="data_reuniao">Data da reunião</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input type="date"



                                   name="data_reuniao"



                                   id="data_reuniao"



                                   class="form-control"



                                   value="{{ old('data_reuniao', optional($solicitacao->data_reuniao)->format('Y-m-d')) }}"



                                   required>



                        @else



                            <div class="form-control bg-light">



                                {{ $solicitacao->data_reuniao->format('d/m/Y') }}



                            </div>



                        @endif



                    </div>



                </div>







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="hora_inicio">Horário inicial</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input type="time"



                                   name="hora_inicio"



                                   id="hora_inicio"



                                   class="form-control"



                                   min="06:00"



                                   max="20:00"



                                   step="1800"



                                   value="{{ old('hora_inicio', substr($solicitacao->hora_inicio, 0, 5)) }}"



                                   required>



                        @else



                            <div class="form-control bg-light">



                                {{ substr($solicitacao->hora_inicio, 0, 5) }}



                            </div>



                        @endif



                    </div>



                </div>







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="hora_fim">Horário final</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input type="time"



                                   name="hora_fim"



                                   id="hora_fim"



                                   class="form-control"



                                   min="06:00"



                                   max="20:00"



                                   step="1800"



                                   value="{{ old('hora_fim', substr($solicitacao->hora_fim, 0, 5)) }}"



                                   required>



                        @else



                            <div class="form-control bg-light">



                                {{ substr($solicitacao->hora_fim, 0, 5) }}



                            </div>



                        @endif



                    </div>



                </div>







            </div>







            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="quantidade_pessoas">Quantidade de pessoas</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input type="number"



                                   name="quantidade_pessoas"



                                   id="quantidade_pessoas"



                                   class="form-control"



                                   min="1"



                                   value="{{ old('quantidade_pessoas', $solicitacao->quantidade_pessoas) }}"



                                   required>



                        @else



                            <div class="form-control bg-light">



                                {{ $solicitacao->quantidade_pessoas }}



                            </div>



                        @endif



                    </div>



                </div>







                <div class="col-md-8">



                    <div class="form-group">



                        <label for="responsavel_reuniao">Responsável pela reunião</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input type="text"



                                   name="responsavel_reuniao"



                                   id="responsavel_reuniao"



                                   class="form-control"



                                   value="{{ old('responsavel_reuniao', $solicitacao->responsavel_reuniao) }}"



                                   required>



                        @else



                            <div class="form-control bg-light">



                                {{ $solicitacao->responsavel_reuniao }}



                            </div>



                        @endif



                    </div>



                </div>







            </div>







            <div class="form-group">



                <label for="tema_reuniao">Tema da Reunião / Treinamento</label>







                @if($solicitacao->status === 'pre_solicitada')



                    <textarea name="tema_reuniao"



                              id="tema_reuniao"



                              class="form-control"



                              rows="3"



                              required>{{ old('tema_reuniao', $solicitacao->tema_reuniao) }}</textarea>



                @else



                    <div class="form-control bg-light"



                         style="height:auto; min-height:80px;">



                        {{ $solicitacao->tema_reuniao }}



                    </div>



                @endif



            </div>







            <hr>







            <h5>



                <i class="fas fa-map-marker-alt"></i>



                Local



            </h5>







            <div class="row">







                <div class="col-md-6">



                    <div class="form-group">



                        <label for="local">Local</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select name="local"



                                    id="local"



                                    class="form-control"



                                    required>



                                <option value="">Selecione</option>



                                <option value="sala_cta"



                                    {{ old('local', $solicitacao->local) === 'sala_cta' ? 'selected' : '' }}>



                                    Sala de Reunião CTA



                                </option>



                                <option value="sala_alinhamento_interno_cta"



                                    {{ old('local', $solicitacao->local) === 'sala_alinhamento_interno_cta' ? 'selected' : '' }}>



                                    Sala de Alinhamento Interno - CTA



                                </option>



                                <option value="sala_area_tecnica"



                                    {{ old('local', $solicitacao->local) === 'sala_area_tecnica' ? 'selected' : '' }}>



                                    Sala Área Técnica



                                </option>



                                <option value="externo"



                                    {{ old('local', $solicitacao->local) === 'externo' ? 'selected' : '' }}>



                                    Externo



                                </option>



                            </select>



                        @else



                            <div class="form-control bg-light">



                                @if($solicitacao->local === 'sala_cta')



                                    Sala de Reunião CTA



                                @elseif($solicitacao->local === 'sala_alinhamento_interno_cta')



                                    Sala de Alinhamento Interno - CTA



                                @elseif($solicitacao->local === 'sala_area_tecnica')



                                    Sala Área Técnica



                                @elseif($solicitacao->local === 'externo')



                                    Externo



                                @else



                                    {{ $solicitacao->local }}



                                @endif



                            </div>



                        @endif



                    </div>



                </div>







                <div class="col-md-6"



                     id="campo_local_externo"



                     style="{{ $solicitacao->local === 'externo' ? '' : 'display:none;' }}">







                    <div class="form-group">



                        <label for="local_externo">Informe o local externo</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <input type="text"



                                   name="local_externo"



                                   id="local_externo"



                                   class="form-control"



                                   value="{{ old('local_externo', $solicitacao->local_externo) }}">



                        @else



                            <div class="form-control bg-light">



                                {{ $solicitacao->local_externo ?: '-' }}



                            </div>



                        @endif



                    </div>



                </div>







            </div>







            <hr>







            <h5>



                <i class="fas fa-coffee"></i>



                Coffee Break



            </h5>







            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="cafe">Solicitação de café</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select name="cafe" id="cafe" class="form-control" required>



                                <option value="sem_cafe" {{ old('cafe', $solicitacao->cafe) === 'sem_cafe' ? 'selected' : '' }}>



                                    Sem café



                                </option>



                                <option value="so_cafe" {{ old('cafe', $solicitacao->cafe) === 'so_cafe' ? 'selected' : '' }}>



                                    Só café



                                </option>



                                <option value="cafe_acompanhamento" {{ old('cafe', $solicitacao->cafe) === 'cafe_acompanhamento' ? 'selected' : '' }}>



                                    Café e acompanhamento



                                </option>



                                <option value="cafe_diferenciado" {{ old('cafe', $solicitacao->cafe) === 'cafe_diferenciado' ? 'selected' : '' }}>



                                    Café diferenciado



                                </option>



                            </select>



                        @else



                            <div class="form-control bg-light">



                                @if($solicitacao->cafe === 'sem_cafe') Sem café



                                @elseif($solicitacao->cafe === 'so_cafe') Só café



                                @elseif($solicitacao->cafe === 'cafe_acompanhamento') Café e acompanhamento



                                @elseif($solicitacao->cafe === 'cafe_diferenciado') Café diferenciado



                                @else {{ $solicitacao->cafe }}



                                @endif



                            </div>



                        @endif



                    </div>



                </div>







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="toalha_tnt">Toalha ou TNT</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select name="toalha_tnt" id="toalha_tnt" class="form-control" required>

                                <option value="0" {{ old('toalha_tnt', $solicitacao->toalha_tnt) == '0' ? 'selected' : '' }}>Não</option>

                                <option value="toalha" {{ old('toalha_tnt', $solicitacao->toalha_tnt) == 'toalha' ? 'selected' : '' }}>Toalha</option>

                                <option value="tnt" {{ old('toalha_tnt', $solicitacao->toalha_tnt) == 'tnt' ? 'selected' : '' }}>TNT</option>

                            </select>



                        @else



                            <div class="form-control bg-light">{{ $solicitacao->toalha_tnt === 'toalha' ? 'Toalha' : ($solicitacao->toalha_tnt === 'tnt' ? 'TNT' : 'Não') }}</div>



                        @endif



                    </div>



                </div>







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="necessario_copa">Necessário copeira?</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select name="necessario_copa" id="necessario_copa" class="form-control" required>



                                <option value="0" {{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') == '0' ? 'selected' : '' }}>Não</option>



                                <option value="1" {{ old('necessario_copa', $solicitacao->necessario_copa ? '1' : '0') == '1' ? 'selected' : '' }}>Sim</option>



                            </select>



                        @else



                            <div class="form-control bg-light">{{ $solicitacao->necessario_copa ? 'Sim' : 'Não' }}</div>



                        @endif



                    </div>



                </div>







            </div>







            <hr>







            <h5>



                <i class="fas fa-bus"></i>



                Transporte



            </h5>







            <div class="row">







                <div class="col-md-4">



                    <div class="form-group">



                        <label for="necessario_transporte">Necessário transporte?</label>







                        @if($solicitacao->status === 'pre_solicitada')



                            <select name="necessario_transporte"



                                    id="necessario_transporte"



                                    class="form-control"



                                    required>



                                <option value="0" {{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') == '0' ? 'selected' : '' }}>Não</option>



                                <option value="1" {{ old('necessario_transporte', $solicitacao->necessario_transporte ? '1' : '0') == '1' ? 'selected' : '' }}>Sim</option>



                            </select>



                        @else



                            <div class="form-control bg-light">{{ $solicitacao->necessario_transporte ? 'Sim' : 'Não' }}</div>



                        @endif



                    </div>



                </div>







            </div>







            <div id="dados_transporte"



                 style="{{ $solicitacao->necessario_transporte ? '' : 'display:none;' }}">







                <div class="alert alert-info">



                    <i class="fas fa-info-circle"></i>



                    O transporte desta reserva não possui nenhum vínculo com o módulo



                    <strong>Solicitação de Transporte</strong>.



                </div>







                <div class="row">







                    <div class="col-md-4">



                        <div class="form-group">



                            <label for="hora_saida_transporte">



                                Horário de saída do transporte



                            </label>







                            @if($solicitacao->status === 'pre_solicitada')



                                <input type="time"



                                       name="hora_saida_transporte"



                                       id="hora_saida_transporte"



                                       class="form-control"



                                       min="06:00"



                                       max="20:00"



                                       step="1800"



                                       value="{{ old('hora_saida_transporte', $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '') }}">



                            @else



                                <div class="form-control bg-light">



                                    {{ $solicitacao->hora_saida_transporte ? substr($solicitacao->hora_saida_transporte, 0, 5) : '-' }}



                                </div>



                            @endif



                        </div>



                    </div>







                    <div class="col-md-4">



                        <div class="form-group">



                            <label for="hora_retorno_transporte">



                                Horário de retorno do transporte



                            </label>







                            @if($solicitacao->status === 'pre_solicitada')



                                <input type="time"



                                       name="hora_retorno_transporte"



                                       id="hora_retorno_transporte"



                                       class="form-control"



                                       min="06:00"



                                       max="20:00"



                                       step="1800"



                                       value="{{ old('hora_retorno_transporte', $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '') }}">



                            @else



                                <div class="form-control bg-light">



                                    {{ $solicitacao->hora_retorno_transporte ? substr($solicitacao->hora_retorno_transporte, 0, 5) : '-' }}



                                </div>



                            @endif



                        </div>



                    </div>







                </div>



            </div>







            @if($solicitacao->status === 'pre_solicitada')



                <hr>







                <h5>



                    <i class="fas fa-comment-alt"></i>



                    Observação para o solicitante



                </h5>







                <div class="form-group mb-0">



                    <textarea name="observacao"



                              id="observacao"



                              class="form-control"



                              rows="4"



                              maxlength="2000"



                              placeholder="Digite uma informação para o solicitante.">{{ old('observacao', $solicitacao->observacao ?? '') }}</textarea>







                    <small class="form-text text-muted">



                        Campo opcional.



                    </small>



                </div>



            @elseif(!empty($solicitacao->observacao))



                <hr>







                <h5>



                    <i class="fas fa-comment-alt"></i>



                    Observação para o solicitante



                </h5>







                <div class="form-control bg-light"



                     style="height:auto; min-height:80px;">



                    {{ $solicitacao->observacao }}



                </div>



            @endif







            @if($solicitacao->status === 'cancelada')



                <hr>







                <h5>



                    <i class="fas fa-ban"></i>



                    Cancelamento



                </h5>







                <div class="form-group">



                    <label>Motivo do cancelamento</label>







                    <div class="form-control bg-light"



                         style="height:auto; min-height:60px;">



                        {{ $solicitacao->motivo_cancelamento ?: '-' }}



                    </div>



                </div>







                @if($solicitacao->data_cancelamento)



                    <div class="form-group">



                        <label>Data do cancelamento</label>







                        <div class="form-control bg-light">



                            {{ $solicitacao->data_cancelamento->format('d/m/Y H:i') }}



                        </div>



                    </div>



                @endif



            @endif







            @if($solicitacao->status === 'agendado')



                <hr>







                <h5>



                    <i class="fas fa-check-circle"></i>



                    Agendamento



                </h5>







                @if($solicitacao->data_agendamento)



                    <div class="form-group mb-0">



                        <label>Data do agendamento</label>







                        <div class="form-control bg-light">



                            {{ $solicitacao->data_agendamento->format('d/m/Y H:i') }}



                        </div>



                    </div>



                @endif



            @endif







        </div>







        <div class="card-footer">







            <a href="{{ request('origem') === 'agendamentos' ? route('reserva-salas.admin.agendados') : route('reserva-salas.admin.index') }}"



               class="btn btn-secondary">



                <i class="fas fa-arrow-left"></i>



                Voltar



            </a>







            @if($solicitacao->status === 'pre_solicitada')







                <button type="submit"



                        class="btn btn-success"



                        id="btnAgendar">



                    <i class="fas fa-check"></i>



                    Agendar



                </button>







                </form>







            @endif







            @if(in_array($solicitacao->status, ['pre_solicitada', 'agendado'], true))







                <button type="button"



                        class="btn btn-danger"



                        data-toggle="modal"



                        data-target="#modalCancelarAdmin">



                    <i class="fas fa-times"></i>



                    Cancelar



                </button>







            @endif







        </div>







        @if(in_array($solicitacao->status, ['pre_solicitada', 'agendado'], true))







            {{-- Modal de cancelamento administrativo --}}



            <div class="modal fade"



                 id="modalCancelarAdmin"



                 tabindex="-1"



                 role="dialog"



                 aria-labelledby="modalCancelarAdminLabel"



                 aria-hidden="true">







                <div class="modal-dialog"



                     role="document">







                    <div class="modal-content">







                        <form method="POST"



                              action="{{ route('reserva-salas.admin.cancelar', $solicitacao->id) }}">







                            @csrf







                            <div class="modal-header bg-danger">







                                <h5 class="modal-title text-white"



                                    id="modalCancelarAdminLabel">







                                    <i class="fas fa-ban mr-1"></i>



                                    Cancelar reserva







                                </h5>







                                <button type="button"



                                        class="close text-white"



                                        data-dismiss="modal"



                                        aria-label="Fechar">







                                    <span aria-hidden="true">&times;</span>







                                </button>







                            </div>







                            <div class="modal-body">







                                <div class="alert alert-warning">







                                    <i class="fas fa-exclamation-triangle mr-1"></i>







                                    <strong>Atenção!</strong>







                                    O administrador pode cancelar esta reserva



                                    a qualquer momento.







                                </div>







                                <div class="form-group mb-0">







                                    <label for="motivo_cancelamento_admin">



                                        Justificativa do cancelamento



                                        <span class="text-danger">*</span>



                                    </label>







                                    <textarea name="motivo_cancelamento"



                                              id="motivo_cancelamento_admin"



                                              class="form-control"



                                              rows="4"



                                              maxlength="1000"



                                              required



                                              placeholder="Informe a justificativa do cancelamento"></textarea>







                                    <small class="form-text text-muted">



                                        A justificativa ficará registrada no sistema.



                                    </small>







                                </div>







                            </div>







                            <div class="modal-footer">







                                <button type="button"



                                        class="btn btn-secondary"



                                        data-dismiss="modal">







                                    <i class="fas fa-arrow-left mr-1"></i>



                                    Fechar







                                </button>







                                <button type="submit"



                                        class="btn btn-danger">







                                    <i class="fas fa-ban mr-1"></i>



                                    Confirmar cancelamento







                                </button>







                            </div>







                        </form>







                    </div>







                </div>







            </div>







        @endif







    </div>







@stop







@section('js')







<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>







<script>



$(function () {







    $('#formAgendarReserva').on('submit', function (event) {







        const form = this;







        if (form.dataset.confirmado === '1') {



            return true;



        }







        event.preventDefault();







        Swal.fire({



            title: 'Confirmar agendamento',



            html: 'Deseja realmente agendar esta reserva?<br><br><strong>Atenção:</strong> qualquer alteração realizada nos dados da solicitação deve ser registrada no campo <strong>Observação para o solicitante</strong>, para que ele receba essa informação.',



            icon: 'question',



            showCancelButton: true,



            confirmButtonText: 'Sim, agendar',



            cancelButtonText: 'Cancelar',



            reverseButtons: true,



            focusCancel: true



        }).then(function (result) {







            if (result.isConfirmed) {



                form.dataset.confirmado = '1';



                form.submit();



            }







        });



    });











    function atualizarLocal() {



        const externo = $('#local').val() === 'externo';







        $('#campo_local_externo').toggle(externo);







        if ($('#local_externo').length) {



            $('#local_externo').prop('required', externo);







            if (!externo) {



                $('#local_externo').val('');



            }



        }



    }







    function atualizarTransporte() {



        const transporte = $('#necessario_transporte').length
            ? $('#necessario_transporte').val() === '1'
            : {{ $solicitacao->necessario_transporte ? 'true' : 'false' }};







        $('#dados_transporte').toggle(transporte);







        if ($('#hora_saida_transporte').length) {



            $('#hora_saida_transporte').prop('required', transporte);



        }







        if ($('#hora_retorno_transporte').length) {



            $('#hora_retorno_transporte').prop('required', transporte);



        }







        if (!transporte) {



            $('#hora_saida_transporte').val('');



            $('#hora_retorno_transporte').val('');



        }



    }







    $('#local').on('change', atualizarLocal);



    $('#necessario_transporte').on('change', atualizarTransporte);







    atualizarLocal();



    atualizarTransporte();







});



</script>



@stop
