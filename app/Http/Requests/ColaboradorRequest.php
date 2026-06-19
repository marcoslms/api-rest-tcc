<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ColaboradorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nome' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                Rule::unique('colaboradores')->ignore($this->route('colaborador')),
            ],
            'cargo' => ['required', 'string', 'max:255'],
            'setor_id' => ['required', 'integer', 'exists:setores,id'],
            'status' => ['required', Rule::in(['ativo', 'inativo'])],
        ];
    }
}
