<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('verifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('demarche_id')->constrained('demarches')->cascadeOnDelete();
            $table->uuid('token')->unique();
            $table->string('demandeur')->nullable();
            $table->text('notes')->nullable();
            $table->integer('pieces_total')->default(0);
            $table->integer('pieces_conformes')->default(0);
            $table->boolean('complet')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('verifications');
    }
};
