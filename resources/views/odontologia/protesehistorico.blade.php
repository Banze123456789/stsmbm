<div class="card">
    <div class="card-body">

        <form method="POST" name="formPlano" id="formPlano" >
            @csrf
            <div align="center"> 
             @if(!empty($mostrarBotaoApagar))
                <h2>Apagar Acompanhamento</h2>
            @else
                <h2>Registrar Fase</h2>
            @endif

                <p><strong>Cartão SUS:</strong> {{$dados->cartaosus}} </p>
                 <p><strong> Nome:</strong> {{$dados->paciente}}</p>
            </div>
            <p><strong>Potese Arcada:</strong> {{$dados->protese_arcada}}&nbsp;&nbsp;&nbsp;&nbsp;<strong>Quantidade:</strong>{{$dados->quantidade}}  </p>

                    <input name="id_protese_plano_acompanhamento" type="hidden" id="id_protese_plano_acompanhamento" value="{{ $dados->id_protese_plano }}">  
     <div class="mt-2">

                {{-- <button class="btn btn-info btn-sm" type="button" data-toggle="collapse" data-target="#historicoAccordion">
                    <i class="fas fa-history"></i> Histórico
                </button> --}}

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
           
         
            </div>
            <div class="row mt-3">
                <div class="col-md-12 d-flex justify-content-end gap-2">

                    <button type="button" class="btn btn-secondary"
                        onclick="window.location.href='{{ route('protesesplano.index') }}'">
                        <i class="fas fa-times"></i> Fechar
                    </button>

                    @if($mostrarBotaoApagar ?? false)
                        <button type="button" class="btn btn-danger" 
                         onclick="apagar({{ $dados->id_protese_plano }},1)">
                            <i class="fas fa-trash"></i> Apagar
                        </button>
                    @endif

                </div>
            </div>
           
           
          
        </form>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

 $(document).ready(function() {
    $('#historicoAccordion').modal('show');




});



    function apagar(id_protese_plano) {
        Swal.fire({
                title: 'Tem certeza?',
                text: "Essa ação não poderá ser desfeita!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Sim, apagar!',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
               

                     $.get('/apagarplanoprotese/' + id_protese_plano )
                    .done(function(resultado) {
                      //  $('#conteudoModal4').html(resultado);
                       if(resultado == 1){

                            {{-- Swal.fire('Apagado!', 'Registro removido com sucesso.', 'success');
                            window.location.href = "{{ route('protesesplano.index') }}"; --}}

                            Swal.fire({
                                icon: 'success',
                                title: 'Sucesso!',
                                text: 'Registro removido com sucesso.'
                            }).then(() => {
                                    window.location.href = "{{ route('protesesplano.index') }}";
                            });
                       }else{
                            Swal.fire({
                                icon: 'danger',
                                title: 'Erro!',
                                text: 'Registro não foi removido.'
                            }).then(() => {
                                window.location.href = "{{ route('protesesplano.index') }}";
                            });

                       }
                    })

                    // Exemplo redirecionando:
                    // window.location.href = '/rota-de-exclusao';

                    // OU submit de form:
                    // document.getElementById('formDelete').submit();
                }
            });




    }

</script>