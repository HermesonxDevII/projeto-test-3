<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLaunchsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('launchs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('property_crm_id');
            $table->string('title');
            $table->string('top_image');
            $table->string('plant_description')->nullable();
            $table->unsignedTinyInteger('status')->nullable();
            $table->timestamps();
            $table->softDeletes();
            // $table->foreign('property_crm_id')->references('id')->on('imovel');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('launchs');
    }
}
