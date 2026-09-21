<div class="card">
    <div class="card-body">

        <form method="POST" name="formPlano" id="formPlano" >
            @csrf
            <div align="center"> 
                <h2> Registrar Fase </h2>
                <p><strong>Cartão SUS:</strong> {{$dados->cartaosus}} </p>
                 <p><strong> Nome:</strong> {{$dados->paciente}}</p>
            </div>
            <p><strong>Potese Arcada:</strong> {{$dados->protese_arcada}}&nbsp;&nbsp;&nbsp;&nbsp;<strong>Quantidade:</strong>{{$dados->quantidade}}  </p>

            <input name="id_protese_plano_acompanhamento" type="hidden" id="id_protese_plano_acompanhamento" value="{{ $dados->id_protese_plano }}">  
     <div class="mt-2">

                <button class="btn btn-info btn-sm" type="button" data-toggle="collapse" data-target="#historicoAccordion">
                    <i class="fas fa-history"></i> Histórico
                </button>

                <div id="historicoAccordion" class="collapse mt-3">
                    <div class="card card-body">

                        @if($historicos->isNotEmpty())

                            <table class="table table-bordered table-sm">
                                <thead>
                                    <tr>
                                        <th>Data</th>
                                        <th>Profissional</th>
                                        <th>Serviço</th>
                                        <th>Ocorrência</th>
                                        <th>Observação</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($historicos as  $item)
                                        <tr>
                                            <td>{{ \Carbon\Carbon::parse($item->data_cadastro)->format('d/m/Y') }}</td>
                                            <td>{{ $item->nome }}</td>
                                            <td>{{ $item->fase }}</td>
                                            <td>{{ $item->ocorrencia }}</td>
                                            <td>{{ $item->observacao }}</td>
                                                    
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>

                        @else
                            <p>Nenhum histórico encontrado.</p>
                        @endif

                    </div>
                </div>

            </div>
            <div class="row"> 
          
                {{-- Profissional --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Profissional</label>
                        <select name="id_colab" id="id_colab" class="form-control">
                        
                           @foreach($colaboradores as $colaborador)
                                <option value="{{ $colaborador->id_colab }}"
                                    @if(!empty($setado) && $setado->id_colab == $colaborador->id_colab) selected @endif>
                                    {{ $colaborador->nome }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Serviço --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Serviço</label>
                        <select  name="id_protese_servico" id="id_protese_servico" class="form-control">
                      

                             @foreach($servicos as $servico)
                                <option value="{{ $servico->id_protese_servico }}"
                                    @if(!empty($setado) && $setado->id_protese_servico == $servico->id_protese_servico) selected @endif>
                                  {{$servico->codigo_fase}} - {{ $servico->fase}} 
                                </option>
                            @endforeach
                           
                        </select>
                    </div>
                </div>
                

                {{-- Ocorrência --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Ocorrência</label>
                        <select  name="id_protese_ocorrencia" id="id_protese_ocorrencia" class="form-control">
                            {{-- @foreach($ocorrencias as $ocorrencia)
                                <option value="{{$ocorrencia->id_protese_ocorrencia}}">{{$ocorrencia->descricao}}</option>
                            @endforeach --}}
                             @foreach($ocorrencias as $ocorrencia)
                                <option value="{{ $ocorrencia->id_protese_ocorrencia }}"
                                    @if(!empty($setado) && $setado->id_protese_ocorrencia == $ocorrencia->id_protese_ocorrencia) selected @endif>
                                    {{ $ocorrencia->descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>
            <div class="row" > 
                 <div class="col-md-4">
                </div>
                <div class="col-md-4"   id="div_motivo_repeticao">
                    <div class="form-group">
                        <label>Motivo Repetição</label>
                        <select name="id_protese_ocorrencia_repeticao" id="id_protese_ocorrencia_repeticao" class="form-control">
                 
                             @foreach($proteseocorrenciarepeticao as $repeticao)
                                <option value="{{ $repeticao->id_protese_ocorrencia_repeticao }}"
                                    @if(!empty($setado) && $setado->id_protese_ocorrencia_repeticao == $repeticao->id_protese_ocorrencia_repeticao) selected @endif>
                                    {{ $repeticao->protese_ocorrencia_repeticao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                  <div class="col-xs-4 col-sm-6"  id="div_observacao">
                            <label for="observacao" class="form-label" style="margin: 10px 30;">Observação</label>
                            <textarea class="form-control" id="observacao" name="observacao" rows="3" placeholder="Máximo 500 caracteres" maxlength="500"></textarea>
                </div>


            

            </div>

         
            </div>
            <div class="row mt-3">
                <div class="col-md-12 text-right">

                  

                    <button type="button" class="btn btn-secondary"  
                     onclick="window.location.href='{{ route('protesesplano.index') }}'">
                        <i class="fas fa-times"></i> Cancelar
                    </button>

                      <button type="button"  name="update" id="update" class="btn btn-success">
                        <i class="fas fa-save"></i> Gravar
                    </button>

                </div>
            </div>
            

        </form>

    </div>
</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/4.4.0/bootbox.min.js"></script>
 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
 <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    

 $(document).ready(function() {


        if( $("#id_protese_ocorrencia").val() == 2 ||    $("#id_protese_ocorrencia").val() == 26 ||  $("#id_protese_ocorrencia").val() == 27 ){
            $('#div_observacao').show();
           
        }else{
            $('#div_observacao').hide();
            $('#observacao').val('');
        } 

       if($('#id_protese_ocorrencia_repeticao').val() == 14 ){
           $('#div_observacao').show();

       } 

        if( $("#id_protese_ocorrencia").val() == 26 ||  $("#id_protese_ocorrencia").val() == 27 ){
            $('#div_servico').hide();
           
        }else{
            $('#div_servico').show();
        } 

        $('#div_motivo_repeticao').hide();

        if( $("#id_protese_ocorrencia").val() == 3 ){
            $('#div_motivo_repeticao').show();

        }

        $(document).on("keydown", "#observacao", function () {
            var caracteresRestantes = 250;
            var caracteresDigitados = parseInt($(this).val().length);
            var caracteresRestantes = caracteresRestantes - caracteresDigitados;

            //$(".caracteres").text(caracteresRestantes);

           // console.log(caracteresDigitados);
        });
      
        $("#id_protese_ocorrencia_repeticao").change(function(){
            var escolha2 = $(this).val();
            if(escolha2 == 14){
                $('#div_observacao').show();

            }else{
                $('#div_observacao').hide();
                $('#observacao').val('');
               // $("#id_protese_ocorrencia_repeticao").val(0);
            }

        });   
 
        $("#id_protese_ocorrencia").change(function(){
             var escolha = $(this).val();
           // alert(escolha);
            if(escolha==2 || escolha==3  || escolha==26 || escolha==27 ){

                if(escolha == 3 ){
                    $('#div_motivo_repeticao').show();
                    $('#div_observacao').hide();
                }else{
                    $('#div_motivo_repeticao').hide();
                    $('#div_observacao').show();
                    $("#id_protese_ocorrencia_repeticao").val(0);
                }
               
              

                if(escolha==26 || escolha==27 ){
                        $('#div_servico').hide();
                
                }else{
                        $('#div_servico').show();

                }
            
            }else{
                $('#div_motivo_repeticao').hide();
                $('#div_motivo_repeticao').val(0);
                $('#div_observacao').hide();
                $('#observacao').val('');
                $('#div_servico').show();
                $("#id_protese_ocorrencia_repeticao").val(0);
            }
        });



        $('.close').click(function() {
            window.location.href = "protese_listagem.php";
        });

        //inicio da gravação
        $('#update').click(function() {

        
            
           // var $btn = $(this).html('Carregando').prop('disabled', true);
            var caracteresDigitados = parseInt($('#observacao').val().length); 

           // alert(caracteresDigitados);

            var erro = '';
 
            if( ($("#id_protese_ocorrencia").val() == 2 || $("#id_protese_ocorrencia").val() == 27) && caracteresDigitados < 10  ){
           
                erro += '-  Preencha o campo Observacao com mais de 10 carecteres<br>';
            }

            if( $("#id_protese_ocorrencia").val() == 3 &&  $('#id_protese_ocorrencia_repeticao').val()== 0){

                erro += '-  Preencha o campo Motivo Repeticao <br>';

            }
            if($('#id_protese_ocorrencia_repeticao').val() == 14  && caracteresDigitados < 10  ){

                erro += '-  Preencha o campo Observacao com mais de 10 carecteres<br>';
            }

          
            if ($('#id_colab').val() == '0') { // se campo for vazio
                erro += '-  Preencha o nome do profissional<br>';
            }
            if ($('#id_protese_servico').val() == '0') { // se campo for vazio
                erro += '-  Preencha a Serviço <br>';
            }
            if ($('#id_protese_ocorrencia').val() == '0') { // se campo for vazio
                erro += '-  Preencha a Ocorrencia <br>';
            }

            if($("#id_protese_ocorrencia").val() == 26 || $("#id_protese_ocorrencia").val() == 27 ){
                $('#id_protese_servico').val(0);

            }

 

            if (erro) {
                Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Preencha todos os campos obrigatórios.',
                        html: erro
                });
              
            }
            if (erro == '') {


                Swal.fire({
                    icon: 'question',
                    title: 'Confirmação',
                    text: 'Deseja continuar?',
                    showCancelButton: true,
                    confirmButtonText: 'Sim',
                    cancelButtonText: 'Não'
                }).then((result) => {
                    if (result.isConfirmed) {
                            $.ajax({
                                url: "{{ route('salvaracompanhamento') }}",
                                type: "POST",
                                data: {
                                   
                                     data: $('#formPlano').serialize(), _token: "{{ csrf_token() }}",
                                },
                                success: function(response) {
                                    if(response == 0){
                                          Swal.fire({
                                            icon: 'success',
                                            title: 'Sucesso!',
                                            text: 'Registro salvo com sucesso!'
                                        }).then(() => {
                                              window.location.href = "{{ route('protesesplano.index') }}";
                                        });
                                      
                                    }
                                    if(response == 1){
                                        Swal.fire({
                                            icon: 'danger',
                                            title: 'Erro!',
                                            text: 'Registro não foi salvo!'
                                        }).then(() => {
                                            //  window.location.href = "{{ route('protesesplano.index') }}";
                                        });       

                                    }
                                    if(response =='erro'){
                                        Swal.fire({
                                            icon: 'danger',
                                            title: 'Erro!',
                                            text: 'Registro não foi salvo, comunicar o suporte!'
                                        }).then(() => {
                                            //  window.location.href = "{{ route('protesesplano.index') }}";
                                        });  

                                    }
                                  
                                }
                            });
                           // console.log('Usuário confirmou');
                        } else {
                            // clicou em "Não"
                            console.log('Usuário cancelou');
                        }
                    });
           


            }
        });


        $('#voltar').click(function(){

            location.reload();

        })

    });

</script>