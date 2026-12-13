<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use App\Models\Votacao\VotacaoCandidato;
use App\Models\Votacao\VotacaoComprovante;
use App\Models\Votacao\VotacaoEvento;
use App\Models\Votacao\VotacaoVoto;
use App\Services\VotacaoElegibilidadeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\EnviarComprovanteVotacao;
use Illuminate\Support\Str;

class VotacaoVotoController extends Controller
{
    /**
     * Lista votações disponíveis
     */
    public function index()
    {
        $usuario = Auth::user();

        $eventos = VotacaoEvento::where('ativo', true)
            ->where('inicio', '<=', now())
            ->where('fim', '>=', now())
            ->orderBy('inicio')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Remove eventos onde usuário não possui permissão
        |--------------------------------------------------------------------------
        */

        $eventosPermitidos = collect();

        foreach ($eventos as $evento) {

            $validacao = app(
                VotacaoElegibilidadeService::class
            )->validar(
                $evento,
                $usuario
            );

            if ($validacao['permitido']) {
                $eventosPermitidos->push($evento);
            }
        }

        if ($eventosPermitidos->isEmpty()) {

            return view(
                'votacao.voto.sem-votacao'
            );
        }

        return view(
            'votacao.voto.index',
            [
                'eventos' => $eventosPermitidos,
            ]
        );
    }

    /**
     * Exibe candidatos
     */
    public function show(Request $request, $id)
    {
        $usuario = Auth::user();

        $evento = $request
            ->attributes
            ->get('evento');

        if (! $evento) {

            $evento = VotacaoEvento::with([
                'unidadesPermitidas',
                'cbosPermitidos',
            ])->findOrFail($id);
        }

        /*
        |--------------------------------------------------------------------------
        | Valida elegibilidade novamente
        |--------------------------------------------------------------------------
        */

        $validacao = app(
            VotacaoElegibilidadeService::class
        )->validar(
            $evento,
            $usuario
        );

        if (! $validacao['permitido']) {

            return redirect()
                ->route('votacao.index')
                ->with(
                    'error',
                    $validacao['mensagem']
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Verifica se usuário já votou
        |--------------------------------------------------------------------------
        */

        $voto = VotacaoVoto::with([
            'candidato',
            'comprovante',
        ])
            ->where(
                'evento_id',
                $evento->id
            )
            ->where(
                'usuario_id',
                $usuario->id
            )
            ->first();

        if ($voto) {

            return view(
                'votacao.voto.ja-votou',
                compact(
                    'evento',
                    'voto'
                )
            );
        }

        $candidatos = VotacaoCandidato::where(
            'evento_id',
            $evento->id
        )
            ->where(
                'ativo',
                true
            )
            ->orderBy(
                'nome_exibicao'
            )
            ->get();

        return view(
            'votacao.voto.votar',
            compact(
                'evento',
                'candidatos'
            )
        );
    }

    /**
     * Registra voto
     */
    public function store(Request $request)
    {
        $request->validate([
            'evento_id' => 'required|exists:votacao_eventos,id',
            'tipo_voto' => 'required|in:CANDIDATO,NULO,BRANCO',
            'candidato_id' => 'nullable|exists:votacao_candidatos,id',
            'cpf' => 'required|string',
            'email' => 'nullable|email',
        ]);

        $usuario = Auth::user();

        if (! $usuario) {

            return back()
                ->with(
                    'error',
                    'Usuário não autenticado.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | CPF DO ELEITOR
        |--------------------------------------------------------------------------
        */

        $cpfInformado = preg_replace(
            '/\D/',
            '',
            $request->cpf
        );

        $cpfUsuario = preg_replace(
            '/\D/',
            '',
            $usuario->login
        );

        if ($cpfInformado !== $cpfUsuario) {

            Log::warning(
                'Tentativa de votar com CPF diferente do usuário autenticado.',
                [
                    'usuario_id' => $usuario->id,
                    'cpf_informado' => $cpfInformado,
                ]
            );

            return back()
                ->with(
                    'error',
                    'O CPF informado não corresponde ao usuário autenticado.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | EVENTO
        |--------------------------------------------------------------------------
        */

        $evento = VotacaoEvento::with([
            'unidadesPermitidas',
            'cbosPermitidos',
        ])->findOrFail(
            $request->evento_id
        );

        /*
        |--------------------------------------------------------------------------
        | ELEGIBILIDADE
        |--------------------------------------------------------------------------
        */

        $validacao = app(
            VotacaoElegibilidadeService::class
        )->validar(
            $evento,
            $usuario
        );

        if (! $validacao['permitido']) {

            Log::warning(
                'Tentativa de voto sem permissão.',
                [
                    'usuario_id' => $usuario->id,
                    'evento_id' => $evento->id,
                    'mensagem' => $validacao['mensagem'],
                ]
            );

            return back()
                ->with(
                    'error',
                    $validacao['mensagem']
                );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDA TIPO DE VOTO
        |--------------------------------------------------------------------------
        */

        $candidato = null;

        if ($request->tipo_voto == 'CANDIDATO') {

            if (! $request->candidato_id) {

                return back()
                    ->with(
                        'error',
                        'Selecione um candidato para registrar seu voto.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Confirma que candidato pertence ao evento
            |--------------------------------------------------------------------------
            */

            $candidato = VotacaoCandidato::where(
                'id',
                $request->candidato_id
            )
                ->where(
                    'evento_id',
                    $evento->id
                )
                ->where(
                    'ativo',
                    true
                )
                ->first();

            if (! $candidato) {

                Log::warning(
                    'Tentativa de votar em candidato inválido.',
                    [
                        'usuario_id' => $usuario->id,
                        'evento_id' => $evento->id,
                        'candidato_id' => $request->candidato_id,
                    ]
                );

                return back()
                    ->with(
                        'error',
                        'Candidato inválido para esta votação.'
                    );
            }

        } else {

            /*
            |--------------------------------------------------------------------------
            | Voto branco ou nulo não pode possuir candidato
            |--------------------------------------------------------------------------
            */

            if ($request->candidato_id) {

                return back()
                    ->with(
                        'error',
                        'Voto nulo ou branco não pode possuir candidato selecionado.'
                    );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | GRAVAÇÃO
        |--------------------------------------------------------------------------
        */

        try {

            DB::beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | Proteção contra voto duplicado
            |--------------------------------------------------------------------------
            |
            | Bloqueia concorrência caso usuário clique várias vezes
            | ou envie duas requisições simultâneas.
            |
            */

            $jaVotou = VotacaoVoto::where(
                'evento_id',
                $evento->id
            )
                ->where(
                    'usuario_id',
                    $usuario->id
                )
                ->lockForUpdate()
                ->exists();

            if ($jaVotou) {

                DB::rollBack();

                return back()
                    ->with(
                        'error',
                        'Você já realizou seu voto neste evento.'
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | Geração protocolo
            |--------------------------------------------------------------------------
            */

            $protocolo = strtoupper(
                date('YmdHis')
                .
                substr(
                    md5(
                        uniqid()
                    ),
                    0,
                    8
                )
            );

            /*
            |--------------------------------------------------------------------------
            /*
            |--------------------------------------------------------------------------
            | IDENTIFICAÇÃO DO DISPOSITIVO
            |--------------------------------------------------------------------------
            | Registra as informações técnicas utilizadas somente
            | para exibição nos relatórios de participação.
            */

            $userAgent = $request->userAgent() ?? '';

            // Dispositivo
            if (preg_match('/ipad|tablet|playbook|silk/i', $userAgent)) {
                $dispositivo = 'Tablet';
            } elseif (preg_match('/mobile|iphone|ipod|android/i', $userAgent)) {
                $dispositivo = 'Celular';
            } else {
                $dispositivo = 'Computador';
            }

            // Sistema operacional
            if (preg_match('/windows nt/i', $userAgent)) {
                $sistemaOperacional = 'Windows';
            } elseif (preg_match('/android/i', $userAgent)) {
                $sistemaOperacional = 'Android';
            } elseif (preg_match('/iphone|ipad|ipod/i', $userAgent)) {
                $sistemaOperacional = 'iOS';
            } elseif (preg_match('/mac os x/i', $userAgent)) {
                $sistemaOperacional = 'macOS';
            } elseif (preg_match('/linux/i', $userAgent)) {
                $sistemaOperacional = 'Linux';
            } else {
                $sistemaOperacional = 'Outro';
            }

            // Navegador
            if (preg_match('/edg/i', $userAgent)) {
                $navegador = 'Edge';
            } elseif (preg_match('/opr|opera/i', $userAgent)) {
                $navegador = 'Opera';
            } elseif (preg_match('/firefox/i', $userAgent)) {
                $navegador = 'Firefox';
            } elseif (preg_match('/chrome|crios/i', $userAgent)) {
                $navegador = 'Chrome';
            } elseif (preg_match('/safari/i', $userAgent)) {
                $navegador = 'Safari';
            } else {
                $navegador = 'Outro';
            }

            /*
            |--------------------------------------------------------------------------
            | REGISTRA VOTO
            |--------------------------------------------------------------------------
            */

            $voto = VotacaoVoto::create([
                'evento_id' => $evento->id,

                'candidato_id' => $candidato
                    ? $candidato->id
                    : null,

                'tipo_voto' => $request->tipo_voto,

                'usuario_id' => $usuario->id,

                'idunidade' => $usuario->idunidade,

                'ip' => $request->ip(),

                'dispositivo' => $dispositivo,

                'sistema_operacional' => $sistemaOperacional,

                'navegador' => $navegador,

                'email' => $request->email,

                'protocolo' => $protocolo,

                'ativo' => true,
            ]);

            /*
            |--------------------------------------------------------------------------
            | COMPROVANTE
            |--------------------------------------------------------------------------
            */

            VotacaoComprovante::create([
                'voto_id' => $voto->id,

                'codigo' => 'VOT-'
                    .
                    strtoupper(
                        Str::random(10)
                    ),

                'cpf' => $cpfInformado,

                'email' => $request->email,

                'data_emissao' => now(),
            ]);

            DB::commit();

        } catch (QueryException $e) {

            DB::rollBack();

            Log::error(
                'Erro banco votação: '
                .
                $e->getMessage()
            );

            return back()
                ->with(
                    'error',
                    'Não foi possível registrar seu voto.'
                );

        } catch (\Exception $e) {

            DB::rollBack();

            Log::error(
                'Erro votação: '
                .
                $e->getMessage()
            );

            return back()
                ->with(
                    'error',
                    'Erro interno ao registrar voto.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | GERA PDF DO COMPROVANTE
        |--------------------------------------------------------------------------
        */

        $filePath = null;

        try {

            $ano = date('Y');

            $diretorio = storage_path(
                "app/public/comprovantes/evento/{$voto->evento_id}/{$ano}"
            );

            if (! file_exists($diretorio)) {

                mkdir(
                    $diretorio,
                    0777,
                    true
                );
            }

            $filePath = $diretorio
                .
                "/comprovante-{$voto->id}.pdf";

            $pdf = Pdf::loadView(
                'votacao.comprovante.pdf',
                [
                    'voto' => $voto->load([
                        'evento',
                        'candidato',
                        'usuario',
                        'comprovante',
                    ]),
                ]
            );

            $pdf->save(
                $filePath
            );

        } catch (\Exception $e) {

            Log::error(
                'Erro gerar PDF votação: '
                .
                $e->getMessage()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | ENVIO EMAIL
        |--------------------------------------------------------------------------
        */

        try {

            if (
                ! empty($request->email)
                &&
                $filePath
                &&
                file_exists($filePath)
            ) {


                EnviarComprovanteVotacao::dispatch(
                    $request->email,
                    $filePath,
                    $evento->titulo,
                    $voto->protocolo
                );
            }

        } catch (\Exception $e) {

            Log::error(
                'Erro envio email votação: '
                .
                $e->getMessage()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | REDIRECIONA PARA COMPROVANTE
        |--------------------------------------------------------------------------
        */

        return redirect()
            ->route(
                'votacao.comprovante',
                $voto->id
            )
            ->with(
                'success',
                'Voto registrado com sucesso.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos não utilizados pelo Resource
    |--------------------------------------------------------------------------
    */

    public function create()
    {
        abort(404);
    }

    public function edit($id)
    {
        abort(404);
    }

    public function update(Request $request, $id)
    {
        abort(404);
    }

    public function destroy($id)
    {
        abort(404);
    }

    /**
     * Apuração da votação
     */
    public function apuracao($eventoId)
    {
        $evento = VotacaoEvento::findOrFail(
            $eventoId
        );

        /*
        |--------------------------------------------------------------------------
        | Resultado por candidato
        |--------------------------------------------------------------------------
        */

        $resultados = VotacaoCandidato::where(
            'evento_id',
            $eventoId
        )
            ->where(
                'ativo',
                true
            )
            ->get()
            ->map(function ($candidato) use ($eventoId) {

                $total = VotacaoVoto::where(
                    'evento_id',
                    $eventoId
                )
                    ->where(
                        'candidato_id',
                        $candidato->id
                    )
                    ->where(
                        'tipo_voto',
                        'CANDIDATO'
                    )
                    ->count();

                return [
                    'candidato' => $candidato,
                    'total' => $total,
                ];
            })
            ->sortByDesc(
                'total'
            )
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Votos brancos
        |--------------------------------------------------------------------------
        */

        $votosBrancos = VotacaoVoto::where(
            'evento_id',
            $eventoId
        )
            ->where(
                'tipo_voto',
                'BRANCO'
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Votos nulos
        |--------------------------------------------------------------------------
        */

        $votosNulos = VotacaoVoto::where(
            'evento_id',
            $eventoId
        )
            ->where(
                'tipo_voto',
                'NULO'
            )
            ->count();

        /*
        |--------------------------------------------------------------------------
        | Total votos
        |--------------------------------------------------------------------------
        */

        $totalVotos = VotacaoVoto::where(
            'evento_id',
            $eventoId
        )
            ->count();

        return view(
            'votacao.resultado.apuracao',
            compact(
                'evento',
                'resultados',
                'votosBrancos',
                'votosNulos',
                'totalVotos'
            )
        );
    }
}