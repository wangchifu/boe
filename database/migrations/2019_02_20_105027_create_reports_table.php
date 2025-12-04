<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');//發佈者
            $table->unsignedInteger('pass_user_id')->nullable();//核准者
            $table->string('name');
            $table->string('die_date');
            $table->string('content')->nullable();
            $table->string('section_id');//教育處的科別：A督學室,B學管科,C國教科,D社教科,E體健科,F特教科,G體設科,G幼教科,I縣網中心
            $table->tinyInteger('situation');//-1暫存；1送出；3通過；0退回；4作廢
            $table->bigInteger('school_set_0')->nullable();
            $table->bigInteger('school_set_1')->nullable();
            $table->bigInteger('school_set_2')->nullable();
            $table->bigInteger('school_set_3')->nullable();
            $table->bigInteger('school_set_4')->nullable();
            $table->timestamp('passed_at');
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
        Schema::dropIfExists('reports');
    }
}
