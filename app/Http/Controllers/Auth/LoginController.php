
<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use App\Models\User;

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
     * Credenciais utilizadas na autenticação.
     */
    protected function credentials(Request $request)
    {
        return [
            'login' => $request->login,
            'password' => $request->password,
        ];
    }

    /**
     * Validação e tentativa de autenticação.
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

        return Auth::attempt(
            $this->credentials($request),
            $request->filled('remember')
        );
    }

    /**
     * Executado após a autenticação bem-sucedida.
     */
    protected function authenticated(Request $request, $user)
    {
        // Bloqueia usuários inativos.
        if (!$user->ativo) {
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'login' => 'Usuário inativo. Procure o administrador.',
                ]);
        }

        // Obriga a troca da senha padrão.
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

        // Recupera a unidade do usuário.
        $unidade = \App\Models\Unidade::where(
            'idunidade',
            $user->idunidade
        )->first();

        // Mantém a unidade disponível pelo relacionamento.
        if ($unidade) {
            $user->setRelation('unidade', $unidade);
        }

        // Armazena os dados da unidade na sessão.
        session([
            'idunidade' => $unidade->idunidade ?? null,
            'unidade' => $unidade->unidade ?? 'Unidade não definida',
        ]);

        // O redirecionamento final será tratado pelo trait.
        return null;
    }

    /**
     * Mensagem quando as credenciais não são aceitas.
     */
    protected function sendFailedLoginResponse(Request $request)
    {
        $user = User::where('login', $request->login)->first();

        if (!$user) {
            throw ValidationException::withMessages([
                'login' => ['Usuário não encontrado.'],
            ]);
        }

        if (!$user->ativo) {
            throw ValidationException::withMessages([
                'login' => ['Usuário inativo. Procure o administrador do sistema.'],
            ]);
        }

        throw ValidationException::withMessages([
            'password' => ['Senha incorreta.'],
        ]);
    }
}
