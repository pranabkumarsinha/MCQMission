<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimecalculatorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('timecalculators', function (Blueprint $table) {
            $table->id();
            $table->string('roll_no');
            $table->bigInteger('test_id')->unsigned()->nullable();
            $table->integer('starttime')->default(0);
            $table->integer('endtime')->default(0);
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
        Schema::dropIfExists('timecalculators');
    }
}
