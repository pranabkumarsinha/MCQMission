<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCommentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('subject_code')->unsigned();
            $table->bigInteger('chapter_code')->unsigned();
            $table->string('author')->nullable();
            $table->string('email')->nullable();
            $table->text('comments')->nullable();
            $table->text('reply')->nullable();
            $table->integer('publish')->default(0);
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
        Schema::dropIfExists('comments');
    }
}
