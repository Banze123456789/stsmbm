@extends('layouts.auth')

@section('content')
<div class="container d-flex align-items-center justify-content-center" style="min-height: 80vh;">

    <div class="card shadow-lg border-0" style="width: 100%; max-width: 420px; border-radius: 16px;">

        <div class="card-header text-center bg-primary text-white" style="border-radius: 16px 16px 0 0;">
            <h5 class="mb-0">Atualize sua senha</h5>
        </div>

        <div class="card-body p-4">

            <p class="text-muted text-center mb-4" style="font-size: 14px;">
                Por segurança, é necessário definir uma nova senha antes de continuar.
            </p>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <strong>Não foi possível atualizar a senha.</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('senha.obrigatoria.update') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nova senha</label>
                    <input type="password"
                           name="password"
                           class="form-control form-control-lg @error('password') is-invalid @enderror"
                           minlength="8"
                           required>
                    <small class="form-text text-muted">
                        A senha deve ter no mínimo <strong>8 caracteres</strong>.
                    </small>
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirmar senha</label>
                    <input type="password"
                           name="password_confirmation"
                           class="form-control form-control-lg @error('password_confirmation') is-invalid @enderror"
                           minlength="8"
                           required>
                    @error('password_confirmation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button class="btn btn-primary btn-lg w-100 mt-2">
                    Atualizar senha
                </button>

            </form>

        </div>

    </div>

</div>
@endsection