<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Unidade;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * Define os campos utilizados na autenticação.
     */
    protected function credentials(Request $request)
    {
        return [
            'login' => $request->login,
            'password' => $request->password,
        ];
    }

    /**
     * Valida os dados e realiza a tentativa de autenticação.
     */
    protected function attemptLogin(Request $request)
    {
        $request->validate([
            'login' => ['required', 'digits:11'],
            'password' => ['required'],
        ], [
            'login.required' => 'Informe o CPF.',
            'login.digits' => 'O CPF deve conter exatamente 11 números.',
            'password.required' => 'Informe a senha.',
        ]);

        $user = User::where('login', $request->login)->first();

        // Usuário inativo não pode entrar.
        // A mensagem será apresentada por sendFailedLoginResponse().
        if ($user && !$user->ativo) {
            return false;
        }

        return Auth::attempt([
            'login' => $request->login,
            'password' => $request->password,
        ], $request->filled('remember'));
    }

    /**
     * Executado pelo fluxo original do Laravel após autenticação.
     */
    protected function authenticated(Request $request, $user)
    {
        // Bloqueia usuário inativo.
        if (!$user->ativo) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'login' => 'Usuário inativo. Procure o administrador.',
                ]);
        }

        // Exige troca de senha quando necessário.
        if ($user->senha_padrao == 1) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('senha.obrigatoria.form');
        }

        // Atualiza a data do último acesso.
        $user->update([
            'last_login_at' => now(),
        ]);

        // Localiza a unidade do usuário.
        $unidade = Unidade::where(
            'idunidade',
            $user->idunidade
        )->first();

        // Mantém o relacionamento disponível.
        if ($unidade) {
            $user->setRelation('unidade', $unidade);
        }

        // Grava os dados da unidade na sessão.
        $request->session()->put([
            'idunidade' => $unidade->idunidade ?? null,
            'unidade' => $unidade->unidade ?? 'Unidade não definida',
        ]);

        return redirect()->intended('/home');
    }

    /**
     * Mensagens específicas para falha de autenticação.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where('login', $request->login)->first();

        if (!$user) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'login' => ['Usuário não encontrado.'],
            ]);
        }

        if (!$user->ativo) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'login' => ['Usuário inativo. Procure o administrador do sistema.'],
            ]);
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            'password' => ['Senha incorreta.'],
        ]);
    }
}
