<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportTempsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_temps', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('report_id');
            $table->text('content');
            $table->string('code')->nullable();
            $table->unsignedInteger('user_id');//使用者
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
        Schema::dropIfExists('report_temps');
    }
}
