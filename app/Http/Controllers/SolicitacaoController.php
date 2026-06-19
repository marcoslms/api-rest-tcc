<?php

namespace App\Http\Controllers;

use App\Http\Requests\SolicitacaoRequest;
use App\Models\Solicitacao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class SolicitacaoController extends Controller
{
    private const RELATIONS = ['colaborador.setor'];

    public function index(): JsonResponse
    {
        return response()->json(
            Solicitacao::query()->with(self::RELATIONS)->orderBy('id')->get()
        );
    }

    public function store(SolicitacaoRequest $request): JsonResponse
    {
        $solicitacao = Solicitacao::query()->create($request->validated());

        return response()->json($solicitacao->load(self::RELATIONS), Response::HTTP_CREATED);
    }

    public function show(Solicitacao $solicitacao): JsonResponse
    {
        return response()->json($solicitacao->load(self::RELATIONS));
    }

    public function update(SolicitacaoRequest $request, Solicitacao $solicitacao): JsonResponse
    {
        $solicitacao->update($request->validated());

        return response()->json($solicitacao->refresh()->load(self::RELATIONS));
    }

    public function destroy(Solicitacao $solicitacao): Response
    {
        $solicitacao->delete();

        return response()->noContent();
    }
}
