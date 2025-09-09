<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumToIncomingLeads extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('incoming_leads', function (Blueprint $table) {
            $table->string('temperature')->after('agency_id')->nullable();
            $table->text('request')->after('temperature')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('incoming_leads', function (Blueprint $table) {
            $table->dropColumn('temperature');
            $table->dropColumn('request');
        });
    }
}
