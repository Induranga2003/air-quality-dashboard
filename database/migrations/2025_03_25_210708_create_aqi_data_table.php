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
       Schema::create('aqi_data', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sensor_id')->constrained();
            $table->integer('aqi_level');
            $table->decimal('pm25', 8, 2);
            $table->decimal('pm10', 8, 2);
            $table->decimal('o3', 8, 2);
            $table->decimal('no2', 8, 2);
            $table->decimal('so2', 8, 2);
            $table->decimal('co', 8, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('aqi_data');
    }
};
