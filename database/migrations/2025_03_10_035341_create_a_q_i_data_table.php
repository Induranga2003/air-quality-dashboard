<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('aqi_data', function (Blueprint $table) {
        $table->id();
        $table->foreignId('sensor_id')->constrained();
        $table->integer('aqi_value');
        $table->timestamp('recorded_at');
        $table->timestamps();
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('a_q_i_data');
    }
};
