<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPassedAtInPostSchoolsView extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("DROP VIEW IF EXISTS post_schools_view");
        DB::statement("CREATE 
VIEW `boe`.`post_schools_view` AS SELECT 
		 `ps`.`id` AS `ps_id`,
        `p`.`id` AS `id`,
        `p`.`post_no` AS `post_no`,
        `p`.`category_id` AS `category_id`,
        `p`.`section_id` AS `section_id`,
        `p`.`user_id` AS `user_id`,
        `p`.`pass_user_id` AS `pass_user_id`,
        `u`.`name` AS `name`,
        `ps`.`code` AS `code`,
        `p`.`situation` AS `situation`,
        `p`.`type` AS `type`,
        `p`.`another` AS `another`,
        `p`.`title` AS `title`,
        `p`.`content` AS `content`,
        `ps`.`signed_user_id` AS `signed_user_id`,
        `ps`.`signed_at` AS `signed_at`,
        `p`.`passed_at` AS `passed_at`,
        `p`.`created_at` AS `created_at`,
        `p`.`updated_at` AS `updated_at`,
        `p`.`views` AS `views`,
        `ps`.`signed_quickly` AS `signed_quickly`
        FROM
    (`boe`.`posts` `p`
        JOIN `boe`.`post_schools` `ps` 
        JOIN `boe`.`users` `u`
        )
    WHERE
    `p`.`id` = `ps`.`post_id`
            AND `p`.`user_id` = `u`.`id`");
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::statement("DROP VIEW IF EXISTS post_schools_view");
    }
}
