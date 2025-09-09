<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddChannelFieldToMessageSentBrokersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('message_sent_brokers', function (Blueprint $table) {
            $table->enum('channel', [1, 2])->default(1)->after('error_description')->comment('1 = FAC, 2 = WhatsApp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('message_sent_brokers', function (Blueprint $table) {
            $table->dropColumn('channel');
        });
    }
}
