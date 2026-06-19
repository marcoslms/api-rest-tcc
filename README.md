# API REST Institucional

Protótipo acadêmico de uma API para integração e modernização de sistemas institucionais, construído exclusivamente com dados corporativos fictícios.

**Tema do TCC:** “Integração e Modernização de Sistemas Institucionais por Meio de APIs: Proposta de Protótipo Funcional com Dados Corporativos Fictícios”.

## Tecnologias

- PHP 8.3 e Laravel 13
- PostgreSQL 17
- Docker e Docker Compose
- Git
- VS Code como IDE de referência

## Arquitetura

O cliente envia requisições HTTP para controllers REST do Laravel. Os controllers validam os dados por meio de Form Requests, utilizam models Eloquent e persistem os registros no PostgreSQL.

```text
Cliente REST
     |
     v
API REST Laravel
     |
     v
PostgreSQL
```

O domínio possui setores, colaboradores vinculados a um setor e solicitações vinculadas a um colaborador. As respostas de colaboradores incluem o setor; as de solicitações incluem o colaborador e seu setor.

## Instalação com Docker

As portas externas utilizadas são `8088` para a API e `5438` para o PostgreSQL. Na raiz do projeto:

```bash
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
```

O arquivo `.env` já aponta para o hostname interno `postgres`. Para montar uma configuração nova, use:

```bash
cp .env.example .env
docker compose exec app php artisan key:generate
```

Configuração esperada:

```dotenv
DB_CONNECTION=pgsql
DB_HOST=postgres
DB_PORT=5432
DB_DATABASE=api_rest_db
DB_USERNAME=api_rest_user
DB_PASSWORD=api_rest_password
```

O Composer também pode ser executado novamente com `docker compose exec app composer install`. Para executar somente migrations ou seeders:

```bash
docker compose exec app php artisan migrate
docker compose exec app php artisan db:seed
```

Para recriar exclusivamente o banco deste projeto e repopulá-lo:

```bash
docker compose exec app php artisan migrate:fresh --seed
```

## Endpoints

| Método | Endpoint | Operação |
|---|---|---|
| GET | `/api/setores` | Listar setores |
| GET | `/api/setores/{id}` | Consultar setor |
| POST | `/api/setores` | Criar setor |
| PUT | `/api/setores/{id}` | Atualizar setor |
| DELETE | `/api/setores/{id}` | Excluir setor |
| GET | `/api/colaboradores` | Listar colaboradores e setores |
| GET | `/api/colaboradores/{id}` | Consultar colaborador e setor |
| POST | `/api/colaboradores` | Criar colaborador |
| PUT | `/api/colaboradores/{id}` | Atualizar colaborador |
| DELETE | `/api/colaboradores/{id}` | Excluir colaborador |
| GET | `/api/solicitacoes` | Listar solicitações, colaboradores e setores |
| GET | `/api/solicitacoes/{id}` | Consultar solicitação, colaborador e setor |
| POST | `/api/solicitacoes` | Criar solicitação |
| PUT | `/api/solicitacoes/{id}` | Atualizar solicitação |
| DELETE | `/api/solicitacoes/{id}` | Excluir solicitação |

Respostas bem-sucedidas usam `200`, criações `201`, exclusões `204`, registros ausentes `404` e falhas de validação `422`.

## Exemplos JSON

`POST /api/setores`:

```json
{
  "nome": "Jurídico",
  "sigla": "JUR",
  "descricao": "Setor responsável por demandas jurídicas institucionais."
}
```

`POST /api/colaboradores`:

```json
{
  "nome": "Pedro Almeida",
  "email": "pedro.almeida@instituicao.local",
  "cargo": "Assessor Jurídico",
  "setor_id": 1,
  "status": "ativo"
}
```

`POST /api/solicitacoes`:

```json
{
  "colaborador_id": 1,
  "titulo": "Solicitação de acesso ao portal interno",
  "descricao": "Solicito acesso ao portal interno para consulta de informações administrativas.",
  "status": "aberta",
  "data_solicitacao": "2026-06-20"
}
```

Exemplo resumido de resposta de `GET /api/solicitacoes/1`:

```json
{
  "id": 1,
  "titulo": "Solicitação de acesso ao sistema",
  "status": "aberta",
  "data_solicitacao": "2026-06-14",
  "colaborador": {
    "id": 1,
    "nome": "João Silva",
    "setor": { "id": 1, "nome": "Tecnologia da Informação", "sigla": "TI" }
  }
}
```

## Testes rápidos

Execute a suíte automatizada:

```bash
docker compose exec app php artisan test
```

Teste a API em execução com `curl`:

```bash
curl -i http://localhost:8088/api/setores
curl -i http://localhost:8088/api/colaboradores
curl -i http://localhost:8088/api/solicitacoes
curl -i -X POST http://localhost:8088/api/setores -H "Content-Type: application/json" -H "Accept: application/json" -d '{"nome":"Jurídico","sigla":"JUR","descricao":"Demandas jurídicas institucionais."}'
```

## Encerramento e isolamento

Para derrubar **somente os containers e a network deste projeto**, preservando os dados do volume:

```bash
docker compose down
```

O Compose usa exclusivamente os containers `api_rest_app` e `api_rest_postgres`, o volume `api_rest_postgres_data` e a network `api_rest_network`. Não depende de recursos de outros projetos e não executa operações globais de limpeza do Docker. O volume só deve ser removido mediante decisão explícita, pois contém os dados persistidos.
