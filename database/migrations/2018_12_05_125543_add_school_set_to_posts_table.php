<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSchoolSetToPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->unsignedBigInteger('school_set_0')->default(0);
            $table->unsignedBigInteger('school_set_1')->default(0);
            $table->unsignedBigInteger('school_set_2')->default(0);
            $table->unsignedBigInteger('school_set_3')->default(0);
            $table->unsignedBigInteger('school_set_4')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('school_set_0');
            $table->dropColumn('school_set_1');
            $table->dropColumn('school_set_2');
            $table->dropColumn('school_set_3');
            $table->dropColumn('school_set_4');
        });
    }
}
