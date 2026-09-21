@extends('adminlte::page')

@section('title', 'Editar Cargo')

@section('content_header')
    <h1>Editar Cargo: {{ $role->name }}</h1>
@stop

@section('content')
    <div class="card">
        <form id="form_gravar" method="POST" action="{{ route('roles.update', $role->id) }}">
            @csrf
            @method('PUT')
        
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Nome do Cargo:</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Editor" value="{{ $role->name }}">
                </div>

                <hr>
                <h5>Permissões Associadas</h5>
                <div class="row">
                    @foreach($permissions as $permission)
                        <div class="col-md-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" 
                                       name="permissions[]" 
                                       id="perm_{{ $permission->id }}" 
                                       value="{{ $permission->id }}"
                                       {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}>
                                <label for="perm_{{ $permission->id }}" class="custom-control-label">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('roles.index') }}" class="btn btn-default">Cancelar</a>
                <button type="button" id="salvar_cargo" class="btn btn-success">Salvar Alterações</button>
            </div>
        </form>
    </div>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function(){
        $('#salvar_cargo').click(function(){
            var erro = '';
            
            if($('#name').val().trim() == ''){
                erro += '- Campo nome do cargo não pode ser vazio<br>';
            }
            
            if (erro) {
                Swal.fire({
                    icon: 'error',
                    title: 'Atenção',
                    html: erro
                });
            } else {
                Swal.fire({
                    title: 'Confirmar alteração?',
                    text: "O cargo será atualizado no sistema.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#28a745',
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Sim, salvar!',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#form_gravar').submit();
                    }
                });
            }
        });
    });
</script>
@stop