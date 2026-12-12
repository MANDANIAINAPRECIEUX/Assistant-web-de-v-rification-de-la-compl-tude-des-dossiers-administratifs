<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verification_controles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('verification_id')->constrained('verifications')->cascadeOnDelete();
            $table->foreignId('controle_id')->constrained('controles')->cascadeOnDelete();

            $table->unique(['verification_id', 'controle_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verification_controles');
    }
};
