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
        Schema::table('qcms', function (Blueprint $table) {
           $table->float('score');
           $table->integer('time');
            $table->enum('category',['HAZARD','STANDARD','DEATH'])->default('STANDARD');
            $table->enum('level',['EASY','MEDIUM','DIFFICULT'])->default('MEDIUM');
            $table->string('image');
            $table->enum('status',['ACTIVE','DISABLED'])->default('ACTIVE');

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
