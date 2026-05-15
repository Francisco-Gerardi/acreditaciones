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
        Schema::create('asistentes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->string('nombre');
            $table->string('apellido');
            $table->string('dni')->nullable();
            $table->string('email')->nullable();
            $table->string('telefono')->nullable();
            $table->string('institucion')->nullable();
            $table->string('categoria')->nullable();
            $table->enum('estado_pago', ['pendiente', 'pagado', 'exento'])->default('pendiente');
            $table->string('codigo_unico')->unique();
            $table->boolean('acreditado')->default(false);
            $table->timestamp('fecha_acreditacion')->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->unique(['evento_id', 'dni']);
            $table->unique(['evento_id', 'email']);
            $table->index(['evento_id', 'acreditado']);
            $table->index(['evento_id', 'apellido', 'nombre']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistentes');
    }
};
