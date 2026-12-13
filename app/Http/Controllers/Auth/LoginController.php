<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use App\Models\Unidade;

class LoginController extends Controller
{
    use AuthenticatesUsers {
        login as protected loginOriginal;
    }

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    public function login(Request $request)
    {
        Log::info('DIAGNOSTICO LOGIN - ENTRADA LOGIN CONTROLLER', [
            'metodo' => $request->method(),
            'login_presente' => $request->filled('login'),
            'senha_presente' => $request->filled('password'),
            'token_presente' => $request->filled('_token'),
        ]);

        return $this->loginOriginal($request);
    }

    protected function hasTooManyLoginAttempts(Request $request)
    {
        $chave = $this->throttleKey($request);
        $tentativas = $this->limiter()->attempts($chave);

        $bloqueado = $this->limiter()->tooManyAttempts(
            $chave,
            $this->maxAttempts()
        );

        Log::info('DIAGNOSTICO LOGIN - VERIFICACAO THROTTLE', [
            'bloqueado' => $bloqueado,
            'tentativas' => $tentativas,
            'limite' => $this->maxAttempts(),
            'tempo_restante' => $bloqueado
                ? $this->limiter()->availableIn($chave)
                : 0,
        ]);

        return $bloqueado;
    }

    protected function credentials(Request $request)
    {
        return [
            'login' => $request->login,
            'password' => $request->password,
        ];
    }

    protected function attemptLogin(Request $request)
    {
        Log::info('DIAGNOSTICO LOGIN - ENTROU ATTEMPT LOGIN');

        $request->validate([
            'login' => ['required', 'digits:11'],
            'password' => ['required'],
        ], [
            'login.required' => 'Informe o CPF.',
            'login.digits' => 'O CPF deve conter exatamente 11 números.',
            'password.required' => 'Informe a senha.',
        ]);

        $user = User::where('login', $request->login)->first();

        $hashConfere = $user
            ? Hash::check($request->password, $user->password)
            : false;

        Log::info('DIAGNOSTICO LOGIN - TENTATIVA HTTP', [
            'usuario_encontrado' => (bool) $user,
            'usuario_ativo' => $user ? (bool) $user->ativo : null,
            'senha_hash_confere' => $hashConfere,
            'login_tem_11_digitos' => strlen((string) $request->login) === 11,
            'guard' => Auth::getDefaultDriver(),
            'session_disponivel' => $request->hasSession(),
        ]);

        $resultado = Auth::attempt(
            $this->credentials($request),
            $request->boolean('remember')
        );

        Log::info('DIAGNOSTICO LOGIN - RESULTADO AUTH ATTEMPT', [
            'autenticado' => $resultado,
            'auth_check' => Auth::check(),
            'usuario_id' => Auth::id(),
        ]);

        return $resultado;
    }

    protected function authenticated(Request $request, $user)
    {
        Log::info('DIAGNOSTICO LOGIN - METODO AUTHENTICATED', [
            'usuario_id' => $user->id,
            'usuario_ativo' => (bool) $user->ativo,
            'senha_padrao' => (bool) $user->senha_padrao,
            'auth_check' => Auth::check(),
            'session_disponivel' => $request->hasSession(),
        ]);

        if (!$user->ativo) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'login' => 'Usuário inativo. Procure o administrador.',
            ]);
        }

        if ($user->senha_padrao == 1) {
            return redirect()->route('senha.obrigatoria.form');
        }

        $user->update([
            'last_login_at' => now(),
        ]);

        $unidade = Unidade::where(
            'idunidade',
            $user->idunidade
        )->first();

        if ($unidade) {
            $user->setRelation('unidade', $unidade);
        }

        session([
            'idunidade' => $unidade->idunidade ?? null,
            'unidade' => $unidade->unidade ?? 'Unidade não definida',
        ]);

        Log::info('DIAGNOSTICO LOGIN - REDIRECIONAMENTO HOME', [
            'usuario_id' => $user->id,
            'unidade_encontrada' => (bool) $unidade,
            'auth_check' => Auth::check(),
            'auth_id' => Auth::id(),
        ]);

        return redirect()->intended('/home');
    }

    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where('login', $request->login)->first();

        Log::warning('DIAGNOSTICO LOGIN - FALHA DE AUTENTICACAO', [
            'usuario_encontrado' => (bool) $user,
            'usuario_ativo' => $user ? (bool) $user->ativo : null,
            'session_disponivel' => $request->hasSession(),
        ]);

        if (!$user) {
            throw ValidationException::withMessages([
                'login' => ['Usuário não encontrado.'],
            ]);
        }

        if (!$user->ativo) {
            throw ValidationException::withMessages([
                'login' => ['Usuário inativo. Procure o administrador.'],
            ]);
        }

        throw ValidationException::withMessages([
            'password' => ['Senha incorreta.'],
        ]);
    }

    protected function validateLogin(Request $request)
{
    $request->validate([
        'login' => ['required', 'digits:11'],
        'password' => ['required', 'string'], 
    ], [
        'login.required' => 'Informe o CPF.',
        'login.digits' => 'O CPF deve conter exatamente 11 números.',
        'password.required' => 'Informe a senha.',
    ]);
}
}