<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_history', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pharmacy_id');
            $table->uuid('medicine_id');
            $table->uuid('user_id');
            $table->enum('action', [
                'add',
                'remove',
                'adjust',
                'expire'
            ]);
            $table->integer('quantity_before');
            $table->integer('quantity_after');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('pharmacy_id')
                  ->references('id')
                  ->on('pharmacies')
                  ->onDelete('cascade');

            $table->foreign('medicine_id')
                  ->references('id')
                  ->on('medicines')
                  ->onDelete('cascade');

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_history');
    }
};