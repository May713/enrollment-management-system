<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAcademicProgramLevelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('academic_program_levels', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('academic_program_id')->unsigned();
            $table->bigInteger('academic_level_id')->unsigned();
            $table->timestamps();
            $table->foreign('academic_program_id')->references('id')->on('academic_programs')->onDelete('cascade');
            $table->foreign('academic_level_id')->references('id')->on('academic_levels')->onDelete('cascade');
        
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('academic_program_levels');
    }
}
