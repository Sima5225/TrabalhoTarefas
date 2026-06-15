<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categorias extends Model
{
    protected $table = 'categorias';

    protected $fillable = [
        'nomeCategoria',
    ];

    public function tarefas()
    {
        return $this->hasMany(Tarefa::class, 'categoria_id');
    }
}
