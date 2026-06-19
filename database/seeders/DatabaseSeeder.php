<?php

namespace Database\Seeders;

use App\Models\Colaborador;
use App\Models\Setor;
use App\Models\Solicitacao;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $setores = collect([
            ['nome' => 'Tecnologia da Informação', 'sigla' => 'TI', 'descricao' => 'Setor responsável pela gestão de sistemas, infraestrutura e suporte tecnológico.'],
            ['nome' => 'Recursos Humanos', 'sigla' => 'RH', 'descricao' => 'Setor responsável por gestão de pessoas, cadastro funcional e processos internos.'],
            ['nome' => 'Administrativo', 'sigla' => 'ADM', 'descricao' => 'Setor responsável por rotinas administrativas, documentos e apoio operacional.'],
        ])->mapWithKeys(fn (array $dados) => [
            $dados['sigla'] => Setor::query()->create($dados),
        ]);

        $colaboradores = collect([
            ['nome' => 'João Silva', 'email' => 'joao.silva@instituicao.local', 'cargo' => 'Analista de Sistemas', 'setor' => 'TI', 'status' => 'ativo'],
            ['nome' => 'Maria Oliveira', 'email' => 'maria.oliveira@instituicao.local', 'cargo' => 'Analista de Recursos Humanos', 'setor' => 'RH', 'status' => 'ativo'],
            ['nome' => 'Carlos Souza', 'email' => 'carlos.souza@instituicao.local', 'cargo' => 'Assistente Administrativo', 'setor' => 'ADM', 'status' => 'ativo'],
            ['nome' => 'Ana Pereira', 'email' => 'ana.pereira@instituicao.local', 'cargo' => 'Técnica de Suporte', 'setor' => 'TI', 'status' => 'ativo'],
            ['nome' => 'Fernanda Lima', 'email' => 'fernanda.lima@instituicao.local', 'cargo' => 'Coordenadora Administrativa', 'setor' => 'ADM', 'status' => 'ativo'],
        ])->mapWithKeys(function (array $dados) use ($setores): array {
            $sigla = $dados['setor'];
            unset($dados['setor']);
            $dados['setor_id'] = $setores[$sigla]->id;

            $colaborador = Colaborador::query()->create($dados);

            return [$colaborador->nome => $colaborador];
        });

        $solicitacoes = [
            ['colaborador' => 'João Silva', 'titulo' => 'Solicitação de acesso ao sistema', 'descricao' => 'Acesso necessário para execução das atividades institucionais.', 'status' => 'aberta'],
            ['colaborador' => 'Maria Oliveira', 'titulo' => 'Atualização cadastral', 'descricao' => 'Atualização de dados do cadastro funcional.', 'status' => 'em andamento'],
            ['colaborador' => 'Carlos Souza', 'titulo' => 'Solicitação de equipamento', 'descricao' => 'Solicitação de equipamento para apoio às rotinas administrativas.', 'status' => 'aberta'],
            ['colaborador' => 'Ana Pereira', 'titulo' => 'Solicitação de suporte técnico', 'descricao' => 'Atendimento técnico para estação de trabalho.', 'status' => 'concluída'],
            ['colaborador' => 'Fernanda Lima', 'titulo' => 'Solicitação de férias', 'descricao' => 'Solicitação de agendamento do período de férias.', 'status' => 'em análise'],
        ];

        foreach ($solicitacoes as $indice => $dados) {
            $nome = $dados['colaborador'];
            unset($dados['colaborador']);
            $dados['colaborador_id'] = $colaboradores[$nome]->id;
            $dados['data_solicitacao'] = now()->subDays(count($solicitacoes) - $indice)->toDateString();
            Solicitacao::query()->create($dados);
        }
    }
}
