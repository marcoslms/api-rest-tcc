<?php

namespace App\Http\Controllers;

use App\Http\Requests\SetorRequest;
use App\Models\Setor;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class SetorController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Setor::query()->orderBy('id')->get());
    }

    public function store(SetorRequest $request): JsonResponse
    {
        $setor = Setor::query()->create($request->validated());

        return response()->json($setor, Response::HTTP_CREATED);
    }

    public function show(Setor $setor): JsonResponse
    {
        return response()->json($setor);
    }

    public function update(SetorRequest $request, Setor $setor): JsonResponse
    {
        $setor->update($request->validated());

        return response()->json($setor->refresh());
    }

    public function destroy(Setor $setor): Response
    {
        $setor->delete();

        return response()->noContent();
    }
}
