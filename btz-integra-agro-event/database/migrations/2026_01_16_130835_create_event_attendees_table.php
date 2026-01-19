<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('event_attendees', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);
            $table->char('cpf', 11)->unique(); // apenas dígitos

            $table->string('phone', 20); // obrigatório

            // Cidade vinda do IBGE (obrigatório)
            $table->string('city_name', 120);
            $table->char('state_uf', 2);
            $table->unsignedInteger('city_ibge_code');

            $table->string('responsible_tech', 120);

            $table->boolean('label_printed')->default(false);

            $table->timestamps();

            $table->index('name');
            $table->index('created_at');
            $table->index('city_ibge_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('event_attendees');
    }
};
