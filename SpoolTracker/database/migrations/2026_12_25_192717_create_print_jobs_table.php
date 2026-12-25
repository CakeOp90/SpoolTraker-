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
        //task2:create the print_jobs with the foreign keys for the filaments and designs tables
        Schema::create('print_jobs', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->foreignId('filament_id')->constrained('filaments')->onDelete('cascade');
            $table->foreignId('design_id')->constrained('designs')->onDelete('cascade');
            $table->integer('grams_used');
            $table->datetime('print_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('print_jobs');
    }
};
