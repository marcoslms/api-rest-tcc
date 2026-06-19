<?php

namespace App\Http\Controllers;

use App\Http\Requests\ColaboradorRequest;
use App\Models\Colaborador;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ColaboradorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Colaborador::query()->with('setor')->orderBy('id')->get()
        );
    }

    public function store(ColaboradorRequest $request): JsonResponse
    {
        $colaborador = Colaborador::query()->create($request->validated());

        return response()->json($colaborador->load('setor'), Response::HTTP_CREATED);
    }

    public function show(Colaborador $colaborador): JsonResponse
    {
        return response()->json($colaborador->load('setor'));
    }

    public function update(ColaboradorRequest $request, Colaborador $colaborador): JsonResponse
    {
        $colaborador->update($request->validated());

        return response()->json($colaborador->refresh()->load('setor'));
    }

    public function destroy(Colaborador $colaborador): Response
    {
        $colaborador->delete();

        return response()->noContent();
    }
}
