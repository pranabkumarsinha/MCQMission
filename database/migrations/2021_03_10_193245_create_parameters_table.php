<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateParametersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('parameters', function (Blueprint $table) {
            $table->id();
            $table->string('test_name')->nullable();
            $table->string('field1')->nullable();
            $table->integer('qno1')->nullable();
            $table->string('field2')->nullable();
            $table->integer('qno2')->nullable();
            $table->string('field3')->nullable();
            $table->integer('qno3')->nullable();
            $table->string('field4')->nullable();
            $table->integer('qno4')->nullable();
            $table->string('field5')->nullable();
            $table->integer('qno5')->nullable();
            $table->integer('duration')->nullable();
            $table->integer('start_hour')->default(0);
            $table->integer('start_min')->default(0);
            $table->integer('tag')->default(0);
            $table->integer('pin')->default(0);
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
        Schema::dropIfExists('parameters');
    }
}
