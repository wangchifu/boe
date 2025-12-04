<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIndexToPostsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->index('post_no');
            $table->index('user_id');
            $table->index('section_id');
            $table->index('another');
            $table->index('situation');
            $table->index('category_id');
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
            $table->dropIndex(['post_no']);
            $table->dropIndex(['user_id']);
            $table->dropIndex(['section_id']);
            $table->dropIndex(['another']);
            $table->dropIndex(['situation']);
            $table->dropIndex(['category_id']);
        });
    }
}
