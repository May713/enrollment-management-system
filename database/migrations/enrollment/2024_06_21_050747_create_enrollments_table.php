<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEnrollmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('enrollments', function (Blueprint $table) {
            $table->bigIncrements('id');  // Only one auto-increment column
            $table->bigInteger('student_id')->unsigned()->notNull();
            $table->bigInteger('academic_year_id')->unsigned()->nullable();  // Remove auto_increment and primary key
            $table->bigInteger('academic_program_id')->unsigned()->nullable();  // Remove auto_increment and primary key
            $table->bigInteger('academic_level_id')->unsigned()->nullable();  // Remove auto_increment and primary key
            $table->string('roll_no', 255)->nullable();
            $table->string('photo', 255)->nullable();
            $table->date('enrollment_date')->notNull();
            $table->string('status', 255)->nullable();
            $table->timestamps();
        
            // Adding foreign key constraints
            $table->foreign('student_id')->references('id')->on('students')->onDelete('cascade');
            $table->foreign('academic_program_id')->references('id')->on('academic_programs')->onDelete('set null');
            $table->foreign('academic_level_id')->references('id')->on('academic_levels')->onDelete('set null');
        
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('enrollments');
    }
}
