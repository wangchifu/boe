<?php

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\User::truncate(); //清空資料庫
        \App\User::create([
            'username' => 'admin',
            'group_id' => '9',
            'name' => '系統管理員',
            'password' => bcrypt('demo1234'),
            'login_type'=>'local',
            'admin'=>'1',
            'created_at'=>now(),
            'updated_at'=>now(),
            ]);

        $sections = [
            'A'=>'督學室',
            'B'=>'學管科',
            'C'=>'國教科',
            'D'=>'社教科',
            'E'=>'體健科',
            'F'=>'學特科',
            'G'=>'體設科',
            'H'=>'幼教科',
            'I'=>'縣網中心',
        ];
        $i=1;
        foreach($sections as $k=>$v){
            \App\User::create([
                'username' => 'admin'.$i,
                'group_id' => '8',
                'name' => $v.'管理員',
                'password' => bcrypt('demo1234'),
                'login_type'=>'local',
                'section_id'=>$k,
                'created_at'=>now(),
                'updated_at'=>now(),
            ]);
            $i++;
        }

        \App\User::create([
            'username' => 'fake1',
            'group_id' => '2',
            'name' => '假科長',
            'password' => bcrypt('fake1234'),
            'login_type'=>'gsuite',
            'section_id'=>'B',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'fake2',
            'group_id' => '2',
            'name' => '假科員',
            'password' => bcrypt('fake1234'),
            'login_type'=>'gsuite',
            'section_id'=>'B',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'fake3',
            'group_id' => '2',
            'name' => '課督',
            'password' => bcrypt('fake1234'),
            'login_type'=>'gsuite',
            'section_id'=>'A',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'fake4',
            'group_id' => '2',
            'name' => '假科員2',
            'password' => bcrypt('fake1234'),
            'login_type'=>'gsuite',
            'section_id'=>'A',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'ho',
            'group_id' => '1',
            'name' => '和主任',
            'password' => bcrypt('demo1234'),
            'code'=>'074627',
            'school'=>'縣立和美國小',
            'kind'=>'教職員',
            'title'=>'總務主任',
            'login_type'=>'gsuite',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'hei',
            'group_id' => '1',
            'name' => '美組長',
            'password' => bcrypt('demo1234'),
            'code'=>'074627',
            'school'=>'縣立和美國小',
            'kind'=>'教職員',
            'title'=>'教學組長',
            'login_type'=>'gsuite',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'bo',
            'group_id' => '1',
            'name' => '謝主任',
            'password' => bcrypt('demo1234'),
            'code'=>'074628',
            'school'=>'縣立和東國小',
            'kind'=>'教職員',
            'title'=>'教務主任',
            'login_type'=>'gsuite',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'wang',
            'group_id' => '1',
            'name' => '王組長',
            'password' => bcrypt('demo1234'),
            'code'=>'074628',
            'school'=>'縣立和東國小',
            'kind'=>'教職員',
            'title'=>'資訊組長',
            'login_type'=>'gsuite',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'da',
            'group_id' => '1',
            'name' => '大主任',
            'password' => bcrypt('demo1234'),
            'code'=>'074629',
            'school'=>'縣立大嘉國小',
            'kind'=>'教職員',
            'title'=>'學務主任',
            'login_type'=>'gsuite',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

        \App\User::create([
            'username' => 'ga',
            'group_id' => '1',
            'name' => '嘉組長',
            'password' => bcrypt('demo1234'),
            'code'=>'074629',
            'school'=>'縣立大嘉國小',
            'kind'=>'教職員',
            'title'=>'文書組長',
            'login_type'=>'gsuite',
            'created_at'=>now(),
            'updated_at'=>now(),
        ]);

    }
}
