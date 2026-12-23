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
        Schema::table('jobposts', function (Blueprint $table) {
            $table->string('status')->default('active');  // You can use 'banned' or 'active' as status options
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobposts', function (Blueprint $table) {
            //
        });
    }
};
