<?php

use App\Http\Controllers\ColaboradorController;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\SolicitacaoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('setores', SetorController::class)
    ->parameters(['setores' => 'setor']);
Route::apiResource('colaboradores', ColaboradorController::class)
    ->parameters(['colaboradores' => 'colaborador']);
Route::apiResource('solicitacoes', SolicitacaoController::class)
    ->parameters(['solicitacoes' => 'solicitacao']);
