<?php

namespace Tests\Feature;

use App\Models\Colaborador;
use App\Models\Setor;
use App\Models\Solicitacao;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiRestTest extends TestCase
{
    use RefreshDatabase;

    public function test_listagens_retornam_relacionamentos_esperados(): void
    {
        $this->seed();

        $this->getJson('/api/setores')->assertOk()->assertJsonCount(3);
        $this->getJson('/api/colaboradores')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonPath('0.setor.sigla', 'TI');
        $this->getJson('/api/solicitacoes')
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonPath('0.colaborador.setor.sigla', 'TI');
    }

    public function test_criacao_validacao_atualizacao_e_exclusao_de_setor(): void
    {
        $this->postJson('/api/setores', [])->assertUnprocessable();

        $setor = $this->postJson('/api/setores', [
            'nome' => 'Jurídico',
            'sigla' => 'JUR',
            'descricao' => 'Demandas jurídicas.',
        ])->assertCreated()->json();

        $this->putJson('/api/setores/'.$setor['id'], [
            'nome' => 'Assessoria Jurídica',
            'sigla' => 'AJUR',
            'descricao' => null,
        ])->assertOk()->assertJsonPath('sigla', 'AJUR');

        $this->deleteJson('/api/setores/'.$setor['id'])->assertNoContent();
        $this->getJson('/api/setores/'.$setor['id'])->assertNotFound();
    }

    public function test_colaborador_valida_email_unico_e_solicitacao_valida_status(): void
    {
        $setor = Setor::query()->create(['nome' => 'TI', 'sigla' => 'TI']);
        $colaborador = Colaborador::query()->create([
            'nome' => 'João',
            'email' => 'joao@instituicao.local',
            'cargo' => 'Analista',
            'setor_id' => $setor->id,
            'status' => 'ativo',
        ]);

        $this->postJson('/api/colaboradores', [
            'nome' => 'Outro João',
            'email' => $colaborador->email,
            'cargo' => 'Técnico',
            'setor_id' => $setor->id,
            'status' => 'ativo',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');

        $this->postJson('/api/solicitacoes', [
            'colaborador_id' => $colaborador->id,
            'titulo' => 'Teste',
            'descricao' => 'Descrição do teste.',
            'status' => 'inválido',
            'data_solicitacao' => '2026-06-20',
        ])->assertUnprocessable()->assertJsonValidationErrors('status');

        $solicitacao = Solicitacao::query()->create([
            'colaborador_id' => $colaborador->id,
            'titulo' => 'Teste',
            'descricao' => 'Descrição do teste.',
            'status' => 'aberta',
            'data_solicitacao' => '2026-06-20',
        ]);

        $this->getJson('/api/solicitacoes/'.$solicitacao->id)
            ->assertOk()
            ->assertJsonPath('colaborador.setor.id', $setor->id);
    }
}
