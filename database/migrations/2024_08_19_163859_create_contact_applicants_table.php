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
        Schema::create('contact_applicants', function (Blueprint $table) {
            $table->id();
            $table->integer('cv_id'); 
            $table->integer('user_id');
            $table->text('message');
            $table->date('interview_date');
            $table->time('interview_time');
            $table->string('interview_location');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_applicants');
    }
};
