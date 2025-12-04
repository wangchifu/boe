<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReportSchoolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('report_schools', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('report_id');
            $table->string('code');
            $table->unsignedInteger('signed_user_id')->nullable();
            $table->unsignedInteger('review_user_id')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->tinyInteger('situation')->nullable();//1已送出未審核；2長官已讀未審核；3已審核送出；4不填報；5已知逾期；6已知作廢；0退回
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
        Schema::dropIfExists('report_schools');
    }
}
