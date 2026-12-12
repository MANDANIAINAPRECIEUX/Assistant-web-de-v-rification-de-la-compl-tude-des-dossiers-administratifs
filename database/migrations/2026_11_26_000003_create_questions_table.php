<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('demarche_id')->constrained('demarches')->cascadeOnDelete();
            $table->string('code');
            $table->string('libelle');
            $table->text('aide')->nullable();
            $table->integer('ordre')->default(0);
            $table->timestamps();

            $table->unique(['demarche_id', 'code']);
            $table->index(['demarche_id', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
