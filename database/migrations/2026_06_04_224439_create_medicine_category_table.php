<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicine_category', function (Blueprint $table) {
            $table->uuid('medicine_id');
            $table->uuid('category_id');

            $table->primary(['medicine_id', 'category_id']);

            $table->foreign('medicine_id')
                  ->references('id')
                  ->on('medicines')
                  ->onDelete('cascade');

            $table->foreign('category_id')
                  ->references('id')
                  ->on('medicine_categories')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicine_category');
    }
};