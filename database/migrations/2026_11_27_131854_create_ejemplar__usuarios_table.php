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
        Schema::create('ejemplar__usuarios', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('usuario_id')->nullable();

            $table->foreign('usuario_id')
                ->references('id')
                ->on('usuarios')
                ->onDelete('set null')
                ->onUpdate('set null');

            
            $table->unsignedBigInteger('ejemplar_id')->nullable();

            $table->foreign('ejemplar_id')
                ->references('id')
                ->on('ejemplares')
                ->onDelete('set null')
                ->onUpdate('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ejemplar__usuarios');
    }
};
