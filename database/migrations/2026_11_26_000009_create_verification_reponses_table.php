<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_reponses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('verification_id')->constrained('verifications')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->foreignId('option_id')->nullable()->constrained('question_options')->cascadeOnDelete();
            $table->string('valeur')->nullable();

            $table->unique(['verification_id', 'question_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_reponses');
    }
};
