<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarefaController;

Route::resource('tarefas', TarefaController::class);
Route::put('/tarefas/{id}/check', [TarefaController::class, 'checkTask'])->name('tarefas.checkTask');