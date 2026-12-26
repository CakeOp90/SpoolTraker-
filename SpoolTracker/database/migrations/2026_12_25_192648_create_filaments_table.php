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
        Schema::create('filaments', function (Blueprint $table) {
            //Task 2:Create the filaments table 
            $table->id();
            $table->string('material', 255);
            $table->string('colour', 255);
            $table->decimal('price', 5, 2);
            $table->integer('spool_weight');
            $table->integer('low_threshold');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filaments');
    }
};
