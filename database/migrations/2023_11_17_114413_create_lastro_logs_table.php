<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLastroLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lastro_logs', function (Blueprint $table) {
            $table->id();
            $table->integer('client_listing_id')->nullable();
            $table->string('email')->nullable();
            $table->string('number')->nullable();
            $table->string('status')->default('success')->nullable();
            $table->text('message_error')->nullable();
            $table->text('request')->nullable();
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
        Schema::dropIfExists('lastro_logs');
    }
}
