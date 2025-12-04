<?php

use Illuminate\Database\Seeder;

class PostsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Post::truncate(); //清空資料庫
        $arr = array("A", "B", "C");

        for ($i = 1; $i < 200; $i++) {
            \App\Post::create([
                'user_id' => rand(11, 14),
                'category_id' => rand(1, 5),
                'title' => '公告' . $i,
                'content' => '公告內容' . $i,
                'situation' => rand(0, 3),
                'section_id' => $arr[rand(0, 2)],//學管科、督學室、國教科
            'views' => '0',
                'url' => 'http://www.boe.chc.edu.tw',
            'created_at'=>now(),
            'updated_at'=>now(),
            ]);
        }


        \App\Post::create([
            'user_id' => '12',
            'category_id' => '1',
            'title' => '一般公告已退回區',
            'content' => '一般公告已退回的內容',
            'situation' => '0',
            'section_id' => 'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '1',
            'title' => '一般公告已送審中',
            'content' => '一般公告已送審中的內容',
            'situation'=>'1',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '1',
            'title' => '一般公告已讀未審',
            'content' => '一般公告已讀未審的內容',
            'situation'=>'2',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '1',
            'title' => '一般公告已審核通過',
            'content' => '一般公告已審核通過內容',
            'situation'=>'3',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);



        \App\Post::create([
            'user_id' => '12',
            'category_id' => '2',
            'title' => '競賽訊息已退回區',
            'content' => '競賽訊息已退回的內容',
            'situation'=>'0',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '2',
            'title' => '競賽訊息已送審中',
            'content' => '競賽訊息已送審中的內容',
            'situation'=>'1',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '2',
            'title' => '競賽訊息已讀未審',
            'content' => '競賽訊息已讀未審的內容',
            'situation'=>'2',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '2',
            'title' => '競賽訊息已審核通過',
            'content' => '競賽訊息已審核通過內容',
            'situation'=>'3',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);



        \App\Post::create([
            'user_id' => '12',
            'category_id' => '3',
            'title' => '活動成果已退回區',
            'content' => '活動成果已退回的內容',
            'situation' => '4',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '3',
            'title' => '活動成果已送審中',
            'content' => '活動成果已送審中的內容',
            'situation'=>'1',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '3',
            'title' => '活動成果已讀未審',
            'content' => '活動成果已讀未審的內容',
            'situation'=>'2',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '3',
            'title' => '活動成果已審核通過',
            'content' => '活動成果已審核通過內容',
            'situation'=>'3',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);



        \App\Post::create([
            'user_id' => '12',
            'category_id' => '4',
            'title' => '新聞快訊已退回區',
            'content' => '新聞快訊已退回的內容',
            'situation' => '4',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '4',
            'title' => '新聞快訊已送審中',
            'content' => '新聞快訊已送審中的內容',
            'situation'=>'1',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '4',
            'title' => '新聞快訊已讀未審',
            'content' => '新聞快訊已讀未審的內容',
            'situation'=>'2',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);
        \App\Post::create([
            'user_id' => '12',
            'category_id' => '4',
            'title' => '新聞快訊已審核通過',
            'content' => '新聞快訊已審核通過內容',
            'situation'=>'3',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\Post::create([
            'user_id' => '12',
            'category_id' => '5',
            'title' => '簽收公告已審核通過',
            'content' => '簽收公告已審核通過內容',
            'situation'=>'3',
            'section_id'=>'B',//學管科
            'views' => '0',
            'url' => 'http://boe.local',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

    }
}
