<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('question_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->string('valeur');
            $table->string('libelle');
            $table->integer('ordre')->default(0);

            $table->unique(['question_id', 'valeur']);
            $table->index(['question_id', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('question_options');
    }
};
