<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint; // Asegúrate de que esta línea esté
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Cambia 'Table' por 'Blueprint' aquí:
        Schema::create('pedidos', function (Blueprint $table) { 
            $table->id();
            $table->string('cliente');
            $table->decimal('total', 10, 2);
            $table->enum('estado', ['pendiente', 'procesado', 'enviado'])->default('pendiente');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos');
    }
};