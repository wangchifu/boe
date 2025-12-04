<?php

use Illuminate\Database\Seeder;

class PostSchoolTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\PostSchool::truncate(); //清空資料庫
        \App\PostSchool::create([
            'post_id' => '17',
            'code' => '074627',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\PostSchool::create([
            'post_id' => '17',
            'code' => '074628',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\PostSchool::create([
            'post_id' => '17',
            'code' => '0746289',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
    }
}
