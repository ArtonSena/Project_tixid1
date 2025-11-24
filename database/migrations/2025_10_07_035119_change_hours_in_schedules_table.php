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
        Schema::table('schedules', function (Blueprint $table) {
            // proses perubahan time ke array
            //array di migration : json
            $table->json('hours')->change(); //jason singkatan dari javascript object notation
            // array = []
            // json = {} / "[]"
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('schedules', function (Blueprint $table) {
            //menegmbalikan ke tipe data awal
            $table->time('hours')->change();
        });
    }
};
