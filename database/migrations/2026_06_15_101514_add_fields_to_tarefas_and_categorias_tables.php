<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tarefas', function (Blueprint $table) {
            $table->string('tarefa')->after('id');
            $table->text('descricao')->nullable()->after('tarefa');
            $table->unsignedBigInteger('categoria_id')->nullable()->after('descricao');
            $table->string('estado')->default('Por Iniciar')->after('categoria_id');
            $table->index('categoria_id');
        });

        Schema::table('categorias', function (Blueprint $table) {
            $table->string('nomeCategoria')->after('id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tarefas', function (Blueprint $table) {
            $table->dropIndex(['categoria_id']);
            $table->dropColumn(['tarefa', 'descricao', 'categoria_id', 'estado']);
        });

        Schema::table('categorias', function (Blueprint $table) {
            $table->dropColumn('nomeCategoria');
        });
    }
};
