<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuffersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buffers', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('test_id')->unsigned()->nullable();
            $table->string('roll_no');
            $table->string('name');
            $table->bigInteger('question_id')->unsigned();
            $table->text('question');
            $table->text('option1');
            $table->text('option2');
            $table->text('option3');
            $table->text('option4');
            $table->text('solution')->nullable();
            $table->integer('answer');
            $table->integer('reply')->nullable();
            $table->string('subject_code');
            $table->integer('status')->default(0);
            $table->timestamps();

            $table->foreign('test_id')->references('id')->on('parameters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buffers');
    }
}
