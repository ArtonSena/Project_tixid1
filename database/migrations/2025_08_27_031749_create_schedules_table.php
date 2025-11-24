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
                Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            // FK = foreign key ke tabel lain
            $table->foreignId('cinema_id')->constrained('cinemas');
            $table->foreignId('movie_id')->constrained('movies');
            $table->time('hours');
            $table->integer('price');
            $table->timestamps();    // created_at & updated_at
            $table->softDeletes();   // deleted_at
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
