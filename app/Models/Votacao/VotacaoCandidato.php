<?php

namespace App\Models\Votacao;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;
class VotacaoCandidato extends Model
{
    use HasFactory;

    protected $table = 'votacao_candidatos';

    protected $fillable = [
        'evento_id',
        'usuario_id',
        'nome_exibicao',
        'unidade',
        'cargo',
        'foto',
        'ativo'
    ];

    protected $casts = [
        'ativo' => 'boolean'
    ];

    public function evento()
    {
        return $this->belongsTo(VotacaoEvento::class, 'evento_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
    public function votos()
    {
        return $this->hasMany(VotacaoVoto::class, 'candidato_id');
    }

    public function candidatos(VotacaoEvento $evento)
    {
        $candidatos = VotacaoCandidato::with('usuario')
            ->where('evento_id', $evento->id)
            ->orderBy('id')
            ->get();

        return view(
            'votacao.candidatos',
            compact('evento', 'candidatos')
        );
    }
    public function adicionarCandidato(Request $request, VotacaoEvento $evento)
    {
        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id'
        ]);

        $existe = VotacaoCandidato::where('evento_id', $evento->id)
            ->where('usuario_id', $request->usuario_id)
            ->exists();

        if ($existe) {
            return back()->with('warning', 'Este usuário já foi adicionado.');
        }

        VotacaoCandidato::create([
            'evento_id' => $evento->id,
            'usuario_id' => $request->usuario_id,
            'ativo' => true
        ]);

        return back()->with('success', 'Candidato adicionado com sucesso.');
    }
    public function removerCandidato(
    VotacaoEvento $evento,
    VotacaoCandidato $candidato
    ) {
        $candidato->delete();

        return back()->with('success', 'Candidato removido.');
    }
    
}