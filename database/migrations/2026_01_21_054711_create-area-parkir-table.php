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
         Schema::create('area_parkir', function (Blueprint $table) {
            $table->id('id_area');
            $table->string('nama_area', 100);
            $table->integer('kapasitas')->length(5)->unsigned();
            $table->integer('terisi')->length(5)->unsigned();

            $table->timestamps();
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
