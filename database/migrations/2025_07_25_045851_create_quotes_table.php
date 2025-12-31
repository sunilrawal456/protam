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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->integer('quotation_amount_id');
            $table->string('element')->nullable();
            $table->string('glass_A')->nullable();
            $table->string('glass_A_thickness')->nullable();
            $table->string('glass_B')->nullable();
            $table->string('glass_B_thickness')->nullable();
            $table->string('separator')->nullable();
            $table->string('thickness_separator')->nullable();
            $table->string('color_separator')->nullable();
            $table->string('termination')->nullable();
            $table->string('drilling')->nullable();
            $table->string('no_of_drilling')->nullable();
            $table->string('pieced')->nullable();
            $table->string('no_of_pieced')->nullable();
            $table->string('price')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
