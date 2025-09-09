<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLastroLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lastro_leads', function (Blueprint $table) {
            $table->id();
            $table->string('lastro_id')->nullable();
            $table->string('origin')->nullable();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('number');
            $table->string('link')->nullable();
            $table->string('portal_listing_id')->nullable();
            $table->string('client_listing_id')->nullable();
            $table->string('created_at')->nullable();
            $table->text('conversation_summary')->nullable();
            $table->string('conversation_history')->nullable();
            $table->string('transaction_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lastro_leads');
    }
}
