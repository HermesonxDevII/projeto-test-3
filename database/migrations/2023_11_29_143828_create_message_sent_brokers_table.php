<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMessageSentBrokersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('message_sent_brokers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('number')->nullable();
            $table->string('lead_number')->nullable();
            $table->integer('broker_id')->nullable();
            $table->integer('property_id')->nullable();
            $table->integer('team_id')->nullable();
            $table->integer('manager_id')->nullable();
            $table->integer('fac_id')->nullable();
            $table->text('body')->nullable();
            $table->string('origin')->nullable();
            $table->string('type')->nullable();
            $table->string('status')->nullable();
            $table->string('error_description')->nullable();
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
        Schema::dropIfExists('message_sent_brokers');
    }
}
