<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TarefaController;
use App\Http\Controllers\CategoriaController;

Route::get('/', function () {
    return redirect()->route('tarefas.index');
});

Route::resource('tarefas', TarefaController::class);
Route::post('tarefas/{tarefa}/start', [TarefaController::class, 'start'])->name('tarefas.start');
Route::post('tarefas/{tarefa}/complete', [TarefaController::class, 'complete'])->name('tarefas.complete');

Route::resource('categorias', CategoriaController::class);

