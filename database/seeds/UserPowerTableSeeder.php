<?php

use Illuminate\Database\Seeder;

class UserPowerTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\UserPower::truncate(); //清空資料庫
        \App\UserPower::create([
            'section_id' => '074628',
            'user_id' => '17',
            'power_type' => 'A',
        ]);
        \App\UserPower::create([
            'section_id' => '074628',
            'user_id' => '17',
            'power_type' => 'B',
        ]);
        //讓學管科假科長為科室審核者
        \App\UserPower::create([
            'section_id' => 'B',
            'user_id' => '11',
            'power_type' => 'A',
        ]);
    }
}
