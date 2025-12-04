<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSignedQuicklyToPostSchool extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('post_schools', function (Blueprint $table) {
            $table->unsignedInteger('signed_quickly')->nullable()->after('signed_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('post_schools', function (Blueprint $table) {
            $table->dropColumn('signed_quickly');
        });
    }
}
