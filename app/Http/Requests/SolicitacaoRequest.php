<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SolicitacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'colaborador_id' => ['required', 'integer', 'exists:colaboradores,id'],
            'titulo' => ['required', 'string', 'max:255'],
            'descricao' => ['required', 'string'],
            'status' => [
                'required',
                Rule::in(['aberta', 'em andamento', 'em análise', 'concluída', 'cancelada']),
            ],
            'data_solicitacao' => ['required', 'date'],
        ];
    }
}
