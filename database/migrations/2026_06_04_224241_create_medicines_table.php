<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('medicines', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('name');
            $table->string('generic_name')->nullable();
            $table->string('dci')->nullable();
            $table->string('dosage')->nullable();
            $table->enum('form', [
                'tablet',
                'capsule',
                'syrup',
                'injection',
                'cream',
                'drops',
                'other'
            ])->default('other');
            $table->string('laboratory')->nullable();
            $table->string('barcode')->unique()->nullable();
            $table->text('description')->nullable();
            $table->boolean('requires_prescription')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('medicines');
    }
};