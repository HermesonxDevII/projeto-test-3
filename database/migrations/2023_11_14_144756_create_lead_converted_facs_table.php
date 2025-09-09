<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLeadConvertedFacsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lead_converted_facs', function (Blueprint $table) {
            $table->id();
            $table->integer('property_id')->nullable();
            $table->string('number')->nullable();
            $table->string('email')->nullable();
            $table->string('origin')->nullable();
            $table->integer('fac_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lead_converted_facs');
    }
}
