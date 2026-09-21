<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ForcePasswordChange
{
  public function handle($request, Closure $next)
{
    if (auth()->check() && auth()->user()->senha_padrao == 1) {

        if (!$request->is('senha-obrigatoria*')) {
            return redirect()->route('senha.obrigatoria.form');
        }
    }

    return $next($request);
}
}