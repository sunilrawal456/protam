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
        Schema::create('glass_type_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('glass_type_id')->constrained('glass_types')->cascadeOnDelete();
            $table->string('thickness')->nullable;
            $table->decimal('provider_price', 15)->nullable;
            $table->decimal('protam_price', 15)->nullable;
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('glass_type_details');
    }
};
