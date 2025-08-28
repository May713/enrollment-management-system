<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateNotificationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId("user_id")->nullable()->comment('related to users table');
            $table->string('module')->comment('table name or module name');
            $table->integer('module_id')->comment('module id');
            $table->longText('redirect_url')->nullable()->comment('to view page');
            $table->string('message')->comment('message for notification');
            $table->date('read_at')->nullable()->comment('finished reading message');
            $table->softDeletes();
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
        Schema::dropIfExists('notifications');
    }
}
