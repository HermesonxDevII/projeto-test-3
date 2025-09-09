<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateIncomingLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('incoming_leads', function (Blueprint $table) {
            $table->id();
            $table->integer('type_media_id')->nullable();
            $table->integer('media_id')->nullable();
            $table->integer('property_id')->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->text('obs')->nullable();
            $table->integer('fac_status_id')->nullable();
            $table->integer('user_id')->nullable();
            $table->integer('broker_id')->nullable();
            $table->integer('purpose_id')->nullable();
            $table->string('lead_origin')->nullable();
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
        Schema::dropIfExists('incoming_leads');
    }
}
