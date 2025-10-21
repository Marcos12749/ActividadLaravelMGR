<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('productos_mgr', function (Blueprint $table) {
            // Campo ID autoincrementable
            $table->id();
            
            // Campo nombre del producto (máximo 255 caracteres)
            $table->string('nombre', 255);
            
            // Campo descripción del producto (texto largo)
            $table->text('descripcion');
            
            // Campo precio con 8 dígitos y 2 decimales
            $table->decimal('precio', 8, 2);
            
            // Campo stock (cantidad entera sin signo)
            $table->unsignedInteger('stock')->default(0);
            
            // Timestamps automáticos (created_at, updated_at)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('productos_mgr');
    }
};
