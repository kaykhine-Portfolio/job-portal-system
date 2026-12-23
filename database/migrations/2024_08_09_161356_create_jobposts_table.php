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
        Schema::create('jobposts', function (Blueprint $table) {

            $table->id();
            $table->integer('user_id');
            $table->string('img');
            $table->string('title');
            $table->string('company');
            $table->string('location');
            $table->string('vacancy');
            $table->string('job_type');
            $table->text('description');
            $table->text('requirements');
            $table->text('salary');
            $table->date('deadline');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobposts');
    }
};
