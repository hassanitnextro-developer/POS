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
        Schema::create('price_and_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_info_id')->constrained('product_infos')->cascadeOnDelete();
            $table->string('color')->nullable();
            $table->unsignedInteger('quantity');
            $table->unsignedBigInteger('price');
            $table->tinyInteger('tax_type')->default('0')->comment('0=Exclusive ,1=Inclusive');
            $table->tinyInteger('discount_type')->default('0')->comment('0=Percentage ,1=Cash');
            $table->decimal('discount_value');
            $table->unsignedBigInteger('quantity_alert');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_and_stocks');
    }
};
