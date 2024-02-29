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
        Schema::create('examen_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('examen_id')->nullable()->constrained('examens')->cascadeOnDelete();
            $table->string('question');
            $table->string('answer')->nullable();
            $table->string('correct_answer');
            $table->integer('position');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('examen_questions');
    }
};
