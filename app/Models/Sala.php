<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sala extends Model
{
    use HasFactory;

    /**
     * Os atributos que podem ser preenchidos em massa.
     */
    protected $fillable = [
        'tema',
        'descricao',
        'data_hora',
        'numero_participantes',
        'nome_medico',
        'laudo_obrigatorio',
        'usuario_id',
    ];

    /**
     * Converte automaticamente os atributos para os tipos de dados corretos.
     */
    protected $casts = [
        'data_hora' => 'datetime',
        'laudo_obrigatorio' => 'boolean',
    ];

    /**
     * Relação: Uma sala pertence a um Usuário (o médico que a criou).
     */
    public function criador()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }

    /**
     * Relação: Uma sala tem muitos Usuários agendados (participantes).
     * Esta é a relação correta para a tabela pivô 'agendamentos'.
     */
    public function agendamentos()
    {
        return $this->belongsToMany(Usuario::class, 'agendamentos', 'sala_id', 'usuario_id')
                    ->withTimestamps();
    }

    /**
     * Relação: Uma sala pode ter vários laudos pendentes associados a ela.
     */
    public function laudosPendentes()
    {
        return $this->hasMany(LaudoPendente::class, 'sala_id');
    }
    
    /**
     * Relação: Busca o laudo pendente de um usuário específico para esta sala.
     * Útil para verificar o status de um agendamento individual.
     */
    public function laudoPendenteDoUsuarioAtual()
    {
        return $this->hasOne(LaudoPendente::class, 'sala_id')->where('usuario_id', auth()->id());
    }
}

