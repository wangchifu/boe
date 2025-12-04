<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->string('username')->nullable()->unique;
            $table->string('openid')->nullable();
            $table->text('edu_key')->nullable();
            $table->unsignedInteger('group_id');//1是學校單位,2是教育處,8是各科室管理員,9是系統管理員
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('telephone')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('code')->nullable();
            $table->string('other_code')->nullable();
            $table->string('school')->nullable();
            $table->string('kind')->nullable();
            $table->string('title')->nullable();
            $table->string('section_id')->nullable();////教育處的科別：A督學室,B學管科,C國教科,D社教科,E體健科,F特教科,G體設科,G幼教科,I縣網中心
            $table->string('my_section_id')->nullable();//自選教育處的科別：//教育處的科別：教育處的科別：A督學室,B學管科,C國教科,D社教科,E體健科,F特教科,G體設科,G幼教科,I縣網中心
            $table->string('login_type')->nullable();//local為本機登入,gsuite為gsuite登入
            $table->tinyInteger('admin')->nullable();//管理者
            $table->tinyInteger('disable')->nullable();//停用
            $table->timestamp('logined_at')->nullable();
            $table->timestamp('disableed_at')->nullable();
            $table->rememberToken();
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
        Schema::dropIfExists('users');
    }
}
