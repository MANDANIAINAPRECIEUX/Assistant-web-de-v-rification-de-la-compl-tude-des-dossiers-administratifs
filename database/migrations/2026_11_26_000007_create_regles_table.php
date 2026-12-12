<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('regles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('piece_id')->nullable()->constrained('pieces')->cascadeOnDelete();
            $table->foreignId('question_id')->nullable()->constrained('questions')->cascadeOnDelete();
            $table->foreignId('question_source_id')->constrained('questions')->cascadeOnDelete();
            $table->string('operateur')->default('egal'); // 'egal', 'different'
            $table->string('valeur');
            $table->integer('groupe')->default(1);
            $table->timestamps();

            $table->index(['piece_id', 'groupe']);
            $table->index(['question_id', 'groupe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('regles');
    }
};
