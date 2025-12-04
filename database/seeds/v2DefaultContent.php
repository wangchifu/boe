<?php

use Illuminate\Database\Seeder;

class v2DefaultContent extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (!Schema::hasTable('contents')) {
            return;
        }

        DB::table('contents')->whereIn('id',[199501,
        199502,
        199503,
        199701,
        199702])->delete();

        //user_id => 1  admin
        DB::table('contents')->insert([
            'id' => 199501,
            'title' => '處長的話',
            'content' => '待編輯',
            'section_id' => 'I',   
            'user_id' => 1,         
        ]);

        DB::table('contents')->insert([
            'id' => 199502,
            'title' => '業務職掌',
            'content' => '待編輯',
            'section_id' => 'I',   
            'user_id' => 1,         
        ]);

        DB::table('contents')->insert([
            'id' => 199503,
            'title' => '組織架構',
            'content' => '待編輯',
            'section_id' => 'I',   
            'user_id' => 1,         
        ]);

        DB::table('contents')->insert([
            'id' => 199701,
            'title' => '施政目標',
            'content' => '待編輯',
            'section_id' => 'I',   
            'user_id' => 1,         
        ]);

        DB::table('contents')->insert([
            'id' => 199702,
            'title' => '施政計畫',
            'content' => '待編輯',
            'section_id' => 'I',   
            'user_id' => 1,         
        ]);
    }
}
