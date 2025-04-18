<?php

// database/migrations/xxxx_xx_xx_create_simulation_settings_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSimulationSettingsTable extends Migration
{
    public function up()
    {
        Schema::create('simulation_settings', function (Blueprint $table) {
            $table->id();
            $table->integer('frequency')->default(5); // in minutes
            $table->integer('baseline_aqi')->default(50);
            $table->integer('variation')->default(10);
            $table->boolean('is_running')->default(false);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('simulation_settings');
    }
}
