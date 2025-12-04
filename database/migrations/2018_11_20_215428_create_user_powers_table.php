<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserPowersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('user_powers', function (Blueprint $table) {
            $table->increments('id');
            $table->string('section_id');//教育處的科別：A督學室,B學管科,C國教科,D社教科,E體健科,F特教科,G體設科,G幼教科,I縣網中心,074xxx某學校
            $table->unsignedInteger('user_id');
            $table->string('power_type');//A一級審核者(科長、學校主任)，B二級公告、簽收者、資料填報者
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
        Schema::dropIfExists('user_powers');
    }
}
