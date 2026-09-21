
<div class="card">
    <div class="card-body">
          <form class="form" method="POST" name="acompanhamentocpf" id="acompanhamentocpf" >
            @csrf

            {{-- usuário logado --}}
            <input type="hidden" name="idsisusuario" value="{{ auth()->id() }}">

            {{-- id paciente --}}
            <input type="hidden" name="form_idpaciente" value="{{ $pacientes->idpaciente }}">

            <div class="mt-2">
                <div class="col-md-12 text-center">
                    <br>

                    <b>Cartão SUS:</b> {{ $pacientes->cartaosus }} <br>
                    <b>Nome:</b> {{ $pacientes->paciente }} <br>
                    <b>Nascimento:</b> 
                    {{ \Carbon\Carbon::parse($pacientes->datanascimento)->format('d/m/Y') }} <br>

                </div>
            </div>

                 

            <div class="mt-3">
                <div class="col-md-12 text-center">

                    <div class="col-md-6 offset-md-3">
                        <label>CPF</label>
                        <input type="text" class="form-control cpf" id="cpf" name="cpf">
                        <span id="cpf-error" style="color:red; display:none;">CPF inválido</span>
                    </div>

                </div>
            </div>

          
           <div class="row mt-4">
                <div class="col-md-12 text-right">

                 

                    <button type="button" class="btn btn-secondary"  
                     onclick="window.location.href='{{ route('protesesplano.index') }}'">
                        <i class="fas fa-times"></i> Cancelar
                    </button>

                       <button type="button"  name="update" id="update" class=" btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar
                    </button>

                </div>
            </div>

        </form>



    </div>

 </div>   
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- 2. Plugin mask -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js"></script>

<!-- 3. SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
   
   

    var valido=0;

    $('#cpf').on('blur', function() {
        let cpf = $(this).val();

        if (!validarCPF(cpf)) {
            $('#cpf-error').show();
            $(this).addClass('is-invalid');
            valido=1;
        } else {
            $('#cpf-error').hide();
            $(this).removeClass('is-invalid');
            valido=0;
        }
    });

       $('#update').click(function() {

            var erro = '';
           
             if ( valido  == 1) { // se campo for vazio
                erro += '-  Preencha o CPF corretamente <br>';
            }

            if (erro) {
                Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: 'Preencha o CPF é campos obrigatórios.',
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
                                url: "{{ route('salvarcpf') }}",
                                type: "POST",
                                data: {
                                   
                                     data: $('#acompanhamentocpf').serialize(), _token: "{{ csrf_token() }}",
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


    

});

        function validarCPF(cpf) {
            cpf = cpf.replace(/[^\d]+/g,'');

            if(cpf == '') return false;

            // Elimina CPFs inválidos conhecidos
            if (cpf.length != 11 || 
                cpf == "00000000000" || 
                cpf == "11111111111" || 
                cpf == "22222222222" || 
                cpf == "33333333333" || 
                cpf == "44444444444" || 
                cpf == "55555555555" || 
                cpf == "66666666666" || 
                cpf == "77777777777" || 
                cpf == "88888888888" || 
                cpf == "99999999999")
                return false;

            // Valida 1º dígito
            let add = 0;
            for (let i=0; i < 9; i++)
                add += parseInt(cpf.charAt(i)) * (10 - i);

            let rev = 11 - (add % 11);
            if (rev == 10 || rev == 11)
                rev = 0;

            if (rev != parseInt(cpf.charAt(9)))
                return false;

            // Valida 2º dígito
            add = 0;
            for (let i = 0; i < 10; i++)
                add += parseInt(cpf.charAt(i)) * (11 - i);

            rev = 11 - (add % 11);
            if (rev == 10 || rev == 11)
                rev = 0;

            if (rev != parseInt(cpf.charAt(10)))
                return false;

            return true;
        }
</script>