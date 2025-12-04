<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSystemPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('system_posts', function (Blueprint $table) {
            $table->increments('id');
            $table->string('content')->nullable();
            $table->string('start_date');
            $table->string('end_date');
            $table->unsignedInteger('user_id')->indes();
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
        Schema::dropIfExists('system_posts');
    }
}
