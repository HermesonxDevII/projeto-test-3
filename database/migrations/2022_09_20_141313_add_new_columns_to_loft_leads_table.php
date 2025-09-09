<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNewColumnsToLoftLeadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('loft_leads', function (Blueprint $table) {
            $table->string('lead_email')->after('imovel_id')->nullable();
            $table->string('broker_id')->after('lead_email')->nullable();
            $table->string('virtual_room')->after('broker_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('loft_leads', function (Blueprint $table) {
            $table->dropColumn('lead_email');
            $table->dropColumn('broker_id');
            $table->dropColumn('virtual_room');
        });
    }
}
