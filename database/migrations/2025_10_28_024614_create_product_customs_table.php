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
        Schema::create('product_customs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_info_id')->constrained('product_infos')->cascadeOnDelete();
            $table->foreignId('warranty_id')->constrained('warranties')->cascadeOnDelete();
            $table->date('manu_date');
            $table->date('exp_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_customs');
    }
};
