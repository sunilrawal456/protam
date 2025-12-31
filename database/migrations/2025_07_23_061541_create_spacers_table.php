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
        Schema::create('spacers', function (Blueprint $table) {
            $table->id();
            $table->Integer('spacer_category_id')->nullable();
            $table->string('spacer_name')->nullable();
            $table->string('thickness')->nullable();
            $table->string('protam_price')->nullable();
            $table->string('provider_price')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spacers');
    }
};
