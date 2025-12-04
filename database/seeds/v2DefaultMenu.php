<?php

use Illuminate\Database\Seeder;

class v2DefaultMenu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (!Schema::hasTable('menus')) {
            return;
        }

        DB::table('menus')->whereIn('id',[99500,
        99501,
        99502,
        99503,
        99504,
        99600,
        99601,
        99602,
        99603,
        99604,
        99700,
        99701,
        99702,
        99703,
        99800,
        99801,
        99900,
        99901,
        99902,
        99903,
        995021,
        995022,
        997031,
        997032,
        997033,
        997034,
        997035,
        997036,
        997037,
        997038,
        997039])->delete();

         //組織介紹
         DB::table('menus')->insert([
            'id' => 99500,
            'belong' => 0,
            'type' => 1,
            'name' => '組織介紹',
            'path' => '>0>',
            "order_by" => 1,
        ]);

        DB::table('menus')->insert([
            'id' => 99501,
            'belong' => 99500,
            'type' => 2,
            'name' => '處長的話',
            'path' => '>0>99500',
            'link' => '/contents/199501/show',
            "order_by" => 1,
        ]);

        DB::table('menus')->insert([
            'id' => 99502,
            'belong' => 99500,
            'type' => 1,
            'name' => '主管簡介',
            'path' => '>0>99500',
            "order_by" => 2,
        ]);

        DB::table('menus')->insert([
            'id' => 995021,
            'belong' => 99502,
            'type' => 2,
            'name' => '處長',
            'path' => '>0>99502',
            'link' => '/introduction/people/show2/1',
            "order_by" => 1,
        ]);

        DB::table('menus')->insert([
            'id' => 995022,
            'belong' => 99502,
            'type' => 2,
            'name' => '副處長',
            'path' => '>0>99502',
            'link' => '/introduction/people/show2/2',
            "order_by" => 2,
        ]);


        DB::table('menus')->insert([
            'id' => 99503,
            'belong' => 99500,
            'type' => 2,
            'name' => '業務職掌',
            'path' => '>0>99500',
            'link' => '/contents/199502/show',
            "order_by" => 3,
        ]);

        DB::table('menus')->insert([
            'id' => 99504,
            'belong' => 99500,
            'type' => 2,
            'name' => '組織架構',
            'path' => '>0>99500',
            'link' => '/contents/199503/show',
            "order_by" => 4,
        ]);

         //訊息公告
         DB::table('menus')->insert([
            'id' => 99600,
            'belong' => 0,
            'type' => 1,
            'name' => '訊息公告',
            'path' => '>0>',
            "order_by" => 2,
        ]);

         DB::table('menus')->insert([
            'id' => 99601,
            'belong' => 99600,
            'type' => 2,
            'name' => '一般公告',
            'path' => '>0>99600',
            'link' => '/bulletin/1',
            "order_by" => 1,
        ]);

        DB::table('menus')->insert([
            'id' => 99602,
            'belong' => 99600,
            'type' => 2,
            'name' => '競賽訊息',
            'path' => '>0>99600',
            'link' => '/bulletin/2',
            "order_by" => 2,
        ]);

        DB::table('menus')->insert([
            'id' => 99603,
            'belong' => 99600,
            'type' => 2,
            'name' => '活動成果',
            'path' => '>0>99600',
            'link' => '/bulletin/3',
            "order_by" => 3,
        ]);

        DB::table('menus')->insert([
            'id' => 99604,
            'belong' => 99600,
            'type' => 2,
            'name' => '新聞快訊',
            'path' => '>0>99600',
            'link' => '/bulletin/4',
            "order_by" => 4,
        ]);



         //業務資訊
         DB::table('menus')->insert([
            'id' => 99700,
            'belong' => 0,
            'type' => 1,
            'name' => '業務資訊',
            'path' => '>0>',
            "order_by" => 3
        ]);


        DB::table('menus')->insert([
            'id' => 99701,
            'belong' => 99700,
            'type' => 2,
            'name' => '施政目標',
            'path' => '>0>99700',
            'link' => '/contents/199701/show',
            "order_by" => 1,
        ]);

        DB::table('menus')->insert([
            'id' => 99702,
            'belong' => 99700,
            'type' => 2,
            'name' => '施政計畫',
            'path' => '>0>99700',
            'link' => '/contents/199702/show',
            "order_by" => 2,
        ]);

        //業務專區
        DB::table('menus')->insert([
            'id' => 99703,
            'belong' => 99700,
            'type' => 1,
            'name' => '業務專區',
            'path' => '>0>99700',
            'link' => '/',
            "order_by" => 3,
        ]);

        DB::table('menus')->insert([
            'id' => 997031,
            'belong' => 99703,
            'type' => 2,
            'name' => '督學室',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/A',
            'order_by' => 1,
        ]);

        DB::table('menus')->insert([
            'id' => 997032,
            'belong' => 99703,
            'type' => 2,
            'name' => '學管科',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/B',
            'order_by' => 2,
        ]);

        DB::table('menus')->insert([
            'id' => 997033,
            'belong' => 99703,
            'type' => 2,
            'name' => '國教科',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/C',
            'order_by' => 3,
        ]);

        DB::table('menus')->insert([
            'id' => 997034,
            'belong' => 99703,
            'type' => 2,
            'name' => '社教科',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/D',
            'order_by' => 4,
        ]);


        DB::table('menus')->insert([
            'id' => 997035,
            'belong' => 99703,
            'type' => 2,
            'name' => '體健科',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/E',
            'order_by' => 5,
        ]);


        DB::table('menus')->insert([
            'id' => 997036,
            'belong' => 99703,
            'type' => 2,
            'name' => '學特科',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/F',
            'order_by' => 6,
        ]);

        DB::table('menus')->insert([
            'id' => 997037,
            'belong' => 99703,
            'type' => 2,
            'name' => '幼教科',
            'path' => '>0>99700>99703',
            'link' => '/introduction/organization/show/H',
            'order_by' => 7,
        ]);


        DB::table('menus')->insert([
            'id' => 997038,
            'belong' => 99703,
            'type' => 2,
            'name' => '家庭教育中心',
            'path' => '>0>99700>99703',
            'link' => 'https://chc.familyedu.moe.gov.tw/',
            'order_by' => 8,
            'target'=>'_blank',
        ]);

        DB::table('menus')->insert([
            'id' => 997039,
            'belong' => 99703,
            'type' => 2,
            'name' => '縣網中心',
            'path' => '>0>99700>99703',
            'link' => 'https://www.chc.edu.tw',
            'order_by' => 9,
            'target'=>'_blank',
        ]);


        //★肺炎防疫★
        DB::table('menus')->insert([
            'id' => 99900,
            'belong' => 0,
            'type' => 1,
            'name' => '★肺炎防疫★',
            'path' => '>0>',
            "order_by" => 5,
            'target'=>'_blank',
        ]);

        DB::table('menus')->insert([
            'id' => 99901,
            'belong' => 99900,
            'type' => 2,
            'name' => '肺炎防疫專區',
            'path' => '>0>1>99900',
            'link' => 'https://sites.google.com/chc.edu.tw/health/%E9%A6%96%E9%A0%81',
            "order_by" => 1,
            'target'=>'_blank',
        ]);

        DB::table('menus')->insert([
            'id' => 99902,
            'belong' => 99900,
            'type' => 2,
            'name' => '幼兒親子共學專區',
            'path' => '>0>1>99900',
            'link' => 'https://sites.google.com/chc.edu.tw/chcgelearning/%E9%A6%96%E9%A0%81',
            "order_by" => 2,
            'target'=>'_blank',
        ]);


        DB::table('menus')->insert([
            'id' => 99903,
            'belong' => 99900,
            'type' => 2,
            'name' => '自主學習專區',
            'path' => '>0>1>99900',
            'link' => 'https://sites.google.com/chc.edu.tw/golearn/%E9%A6%96%E9%A0%81',
            "order_by" => 3,
            'target'=>'_blank',
        ]);

        //便民服務
        DB::table('menus')->insert([
            'id' => 99800,
            'belong' => 0,
            'type' => 1,
            'name' => '便民服務',
            'path' => '>0>',
            "order_by" => 4,
        ]);

        DB::table('menus')->insert([
            'id' => 99801,
            'belong' => 99800,
            'type' => 2,
            'name' => '檔案下載',
            'path' => '>0>99800',
            'link' => '/open_file',
            "order_by" => 1,
        ]);



    }
}
