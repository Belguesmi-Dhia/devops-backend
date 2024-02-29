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
        Schema::table('flash_cards', function (Blueprint $table) {
            $table->string('title');
            $table->text('descriptions')->nullable();
            $table->string('image')->nullable();
            $table->boolean('pay')->default(false);
            $table->enum('status',['ACTIVE','DISABLED','PENDING','ARCHIVE'])->default('ACTIVE');
            $table->float('score')->nullable();
            $table->integer('time')->nullable();
            $table->enum('category',['HAZARD','STANDARD','DEATH'])->default('STANDARD');
            $table->enum('level',['EASY','MEDIUM','DIFFICULT'])->default('MEDIUM');
            $table->foreignId('diploma_id')->nullable()->constrained('diplomas')->cascadeOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained('subjects')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
