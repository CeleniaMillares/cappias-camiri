<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('ferias', function (Blueprint $table) {
            $table->uuid('id_feria')->primary();
            $table->string('nombre', 150);
            $table->text('descripcion')->nullable();
            $table->date('fecha');
            $table->date('fecha_fin')->nullable();
            $table->date('fecha_limite_confirmacion')->nullable();
            $table->string('lugar', 255);
            $table->string('imagen_url')->nullable();
            $table->integer('limite_socios')->nullable();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('ferias'); }
};