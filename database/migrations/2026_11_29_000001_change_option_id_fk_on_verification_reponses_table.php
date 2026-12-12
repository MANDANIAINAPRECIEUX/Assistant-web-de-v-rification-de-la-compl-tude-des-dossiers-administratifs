<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('verification_reponses', function (Blueprint $table) {
            $table->dropForeign(['option_id']);
            $table->foreign('option_id')
                ->references('id')
                ->on('question_options')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('verification_reponses', function (Blueprint $table) {
            $table->dropForeign(['option_id']);
            $table->foreign('option_id')
                ->references('id')
                ->on('question_options')
                ->cascadeOnDelete();
        });
    }
};
