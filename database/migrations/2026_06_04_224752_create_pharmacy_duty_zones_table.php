<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pharmacy_duty_zones', function (Blueprint $table) {
            $table->uuid('pharmacy_id');
            $table->uuid('zone_id');

            $table->primary(['pharmacy_id', 'zone_id']);

            $table->foreign('pharmacy_id')
                  ->references('id')
                  ->on('pharmacies')
                  ->onDelete('cascade');

            $table->foreign('zone_id')
                  ->references('id')
                  ->on('duty_zones')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pharmacy_duty_zones');
    }
};