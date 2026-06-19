<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Solicitacao extends Model
{
    protected $table = 'solicitacoes';

    protected $fillable = [
        'colaborador_id',
        'titulo',
        'descricao',
        'status',
        'data_solicitacao',
    ];

    protected function casts(): array
    {
        return ['data_solicitacao' => 'date:Y-m-d'];
    }

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(Colaborador::class);
    }
}
