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
        Schema::create('ConfiguracioProjectes', function (Blueprint $table) {
            $table->id();

            // FK -> Projecte - Configuracio
            $table->foreignId('projecte_id')
                ->unique()
                ->constrained('projectes')
                ->onDelete('cascade');

            $table->enum('plantilla_correus',[
                'FORMAL',
                'INFORMAL',
                'TECNICA'
            ])->default('FORMAL');

            $table->boolean('notificacions_actives')->default(true);
            $table->json('workflow_personalitzat')->nullable();
            $table->boolean('requereix_aprovacio_client')->default(false);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ConfiguracioProjectes');
    }
};
