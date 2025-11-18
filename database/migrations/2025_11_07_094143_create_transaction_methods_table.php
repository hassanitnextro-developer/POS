<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('transaction_methods')) {
            Schema::create('transaction_methods', function (Blueprint $table) {
                $table->id();
                $table->foreignId('transaction_id')->constrained()->onDelete('cascade');
                $table->string('method');
                $table->decimal('amount', 10, 2);
                $table->string('reference')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('transaction_methods');
    }
};