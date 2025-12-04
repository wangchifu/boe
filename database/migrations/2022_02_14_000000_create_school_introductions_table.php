<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSchoolIntroductionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('school_introductions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('code_no');
            $table->string('pic1')->nullable();
            $table->string('pic2')->nullable();
            $table->text('introduction1')->nullable();
            $table->text('introduction2')->nullable();
            $table->string('website')->nullable();
            $table->string('facebook')->nullable();
            $table->string('wiki')->nullable();
            $table->unsignedInteger('user_id');        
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
        Schema::dropIfExists('school_introductions');
    }
}
