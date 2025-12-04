<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('post_no')->nullable();//行政公告官方編號
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('pass_user_id')->nullable();
            $table->unsignedInteger('category_id');//1一般公告,2競賽訊息,3活動成果,4新聞快訊,5行政公告
            $table->string('title');
            $table->text('content');
            $table->text('feedback_reason')->nullable();//退回理由
            $table->text('for_schools')->nullable();//行政公告給誰
            $table->tinyInteger('situation');//-1暫存；1已送出未審核；2長官已讀未審核；3已審核送出；4作廢；0退回
            $table->tinyInteger('type')->nullable();//null為一般 1為急件
            $table->tinyInteger('another')->nullable();//1為轉發一般公告出去
            $table->string('section_id');//教育處的科別：A督學室,B學管科,C國教科,D社教科,E體健科,F特教科,G體設科,G幼教科,I縣網中心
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
        Schema::dropIfExists('posts');
    }
}
