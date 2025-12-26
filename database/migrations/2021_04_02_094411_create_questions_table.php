<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuestionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->text('question');
            $table->text('option1');
            $table->text('option2');
            $table->text('option3');
            $table->text('option4');
            $table->text('solution')->nullable();
            $table->integer('answer');
            $table->bigInteger('subject_code')->unsigned();
            $table->bigInteger('chapter_code')->unsigned();
            $table->bigInteger('user_id')->unsigned();

            $table->integer('tag')->default(0);
            $table->timestamps();

            $table->foreign('subject_code')->references('id')->on('subjects')->onDelete('cascade');
            $table->foreign('chapter_code')->references('id')->on('chapters')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('questions');
    }
}
