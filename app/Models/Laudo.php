<?php 
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Laudo extends Model
{
    use HasFactory;

    protected $fillable = [
        'usuario_id',
        'nome',
        'data_nascimento',
        'rg',
        'cpf',
        'medico',
        'crm',
        'especialidade',
        'contato_medico',
        'detalhes',
        'diagnostico',
        'arquivo_pdf',
        'condicao', // Adicione este campo se usar status no laudo definitivo
    ];

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id');
    }


}
     

