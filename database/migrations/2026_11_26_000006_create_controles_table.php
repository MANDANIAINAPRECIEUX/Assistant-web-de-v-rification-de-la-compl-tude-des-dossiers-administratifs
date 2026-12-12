<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('controles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('piece_id')->constrained('pieces')->cascadeOnDelete();
            $table->string('libelle');
            $table->integer('ordre')->default(0);

            $table->index(['piece_id', 'ordre']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('controles');
    }
};
