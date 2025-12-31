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
        Schema::create('quotation_customer_details', function (Blueprint $table) {
            $table->id();
            $table->string('company')->nullable();
            $table->string('construction_site')->nullable(); 
            $table->string('address')->nullable();
            $table->string('budget')->nullable();
            $table->string('version')->nullable();
            $table->string('quote_date')->nullable();
            $table->string('folio')->nullable();
            $table->string('supervisor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_customer_details');
    }
};
