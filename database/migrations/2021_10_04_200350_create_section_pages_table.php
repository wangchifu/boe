<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSectionPagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('section_pages', function (Blueprint $table) {
            $table->increments('id');
            $table->string('section_id');//處長1 副處長2 專員及督學3 科室代碼 教育處的科別：A督學室,B學管科,C國教科,D社教科,E體健科,F特教科,G體設科,G幼教科,I縣網中心
            $table->string('title');
            $table->text('content')->nullable();
            $table->unsignedInteger('order_by')->nullable();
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
        Schema::dropIfExists('section_pages');
    }
}
