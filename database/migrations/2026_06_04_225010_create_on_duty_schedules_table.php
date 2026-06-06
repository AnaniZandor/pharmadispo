<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('on_duty_schedules', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('pharmacy_id');
            $table->date('duty_date');
            $table->time('open_time')->nullable();
            $table->time('close_time')->nullable();
            $table->boolean('is_24h')->default(false);
            $table->boolean('is_confirmed')->default(false);
            $table->timestamps();

            $table->unique(['pharmacy_id', 'duty_date']);

            $table->foreign('pharmacy_id')
                  ->references('id')
                  ->on('pharmacies')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('on_duty_schedules');
    }
};