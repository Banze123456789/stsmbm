<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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
   
    protected function credentials(Request $request)
    {
        return [
            'login' => $request->login,
            'password' => $request->password,
        ];
    }
protected function authenticated(Request $request, $user)
{

    //dd('ENTROU NO AUTHENTICATED');
    if (!$user->ativo) {
        Auth::logout();

        return redirect()->route('login')
            ->withErrors(['login' => 'Usuário inativo.']);
    }

    // 🔥 FORÇA TROCA DE SENHA
    if ($user->senha_padrao == 1) {

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('senha.obrigatoria.form');
    }

    // atualiza login
    $user->update([
        'last_login_at' => now()
    ]);

    // unidade
    $unidade = \App\Models\Unidade::where('idunidade', $user->idunidade)->first();

    // Mantém a unidade disponível pelo relacionamento, sem criar um atributo
    // gravável chamado unidade_nome na tabela usuarios.
    if ($unidade) {
        $user->setRelation('unidade', $unidade);
    }

    session([
        'idunidade' => $unidade->idunidade ?? null,
        'unidade'   => $unidade->unidade ?? 'Unidade não definida',
    ]);

    return redirect()->intended('/home');
}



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
                'login' => ['Usuário inativo. Procure o administrador.'],
            ]);
        }

        throw \Illuminate\Validation\ValidationException::withMessages([
            'password' => ['Senha incorreta.'],
        ]);
    }
//   protected function attemptLogin(Request $request)
//     {
//         $user = User::where('login', $request->login)->first();

//         // 🔴 bloqueia inativo com mensagem
//         if ($user && $user->ativo == 0) {
//             return back()
//                 ->withErrors(['login' => 'Usuário inativo. Contate o administrador.'])
//                 ->withInput();
//         }

//         return Auth::attempt([
//             'login' => $request->login,
//             'password' => $request->password,
//         ], $request->filled('remember'));
//     }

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

        // 🔴 bloqueia inativo com mensagem
        if ($user && $user->ativo == 0) {
            return back()
                ->withErrors(['login' => 'Usuário inativo. Contate o administrador.'])
                ->withInput();
        }

        return Auth::attempt([
            'login' => $request->login,
            'password' => $request->password,
        ], $request->filled('remember'));
    }
    // public function login(Request $request)
    // {
    //     $credentials = $request->only('login', 'password');

    //     if (Auth::attempt($credentials)) {

    //         $user = Auth::user();

    //         // ❌ BLOQUEIO DE USUÁRIO INATIVO
    //         if (!$user->ativo) {
    //             Auth::logout();

    //             return back()->withErrors([
    //                 'login' => 'Seu usuário está inativo. Procure o administrador do sistema.'
    //             ]);
    //         }

    //         // ✅ ATUALIZA ÚLTIMO LOGIN
    //         $user->update([
    //             'last_login_at' => now()
    //         ]);

    //         return redirect()->intended('/home');
    //     }

    //     return back()->withErrors([
    //         'login' => 'Login ou senha inválidos.'
    //     ]);
    // }

    public function login(Request $request)
    {
        $request->validate([
            'login' => ['required', 'digits:11'],
            'password' => ['required'],
        ], [
            'login.required' => 'Informe o CPF.',
            'login.digits' => 'O CPF deve conter exatamente 11 números.',
            'password.required' => 'Informe a senha.',
        ]);

        $credentials = $request->only('login', 'password');

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // ❌ BLOQUEIO DE USUÁRIO INATIVO
            if (!$user->ativo) {
                Auth::logout();

                return back()->withErrors([
                    'login' => 'Seu usuário está inativo. Procure o administrador do sistema.'
                ]);
            }

            // ✅ ATUALIZA ÚLTIMO LOGIN
            $user->update([
                'last_login_at' => now()
            ]);

            return redirect()->intended('/home');
        }

        return back()->withErrors([
            'login' => 'Login ou senha inválidos.'
        ]);
    }


}