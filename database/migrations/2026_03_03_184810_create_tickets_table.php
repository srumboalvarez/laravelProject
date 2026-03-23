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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('codi_ticket')->unique()->nullable();
            $table->string('titol')->unique()->nullable();
            $table->string('descripcio');
            $table->integer('hores_estimades')->unsigned()->nullable();
            $table->decimal('hores_reals')->default(0)->nullable();
            $table->date('data_creacio')->nullable();
            $table->date('data_deadline')->nullable();
            $table->date('data_tancament')->nullable();
            $table->enum('estat',[
                'NOU',
                'ASSIGNAT',
                'EN_PROGRES',
                'EN_REVISIO',
                'TANCAT',
            ])->default('NOU');

            // FK -> Projecte - Ticket
            $table->foreignId('projecte_id')
                ->constrained('projectes')
                ->onDelete('cascade');
            // FK -> Ticket - User (creador)
            $table->foreignId('creador_id')
                ->constrained('users')
                ->onDelete('cascade');
            // FK -> Ticket - User (desenvolupador assignat) - Bloc A
            $table->foreignId('developer_id')
                ->nullable()
                ->constrained('users')
                ->onDelete('set null');
            // FK -> Ticket - Ticket (pare) - Bloc C
            $table->foreignId('ticket_pare_id')
                ->nullable()
                ->constrained('tickets')
                ->onDelete('set null');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
