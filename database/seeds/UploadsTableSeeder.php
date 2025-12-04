<?php

use Illuminate\Database\Seeder;

class UploadsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Upload::truncate(); //清空資料庫
        $sections = [
            'A'=>'01_督學室',
            'B'=>'02_學管科',
            'C'=>'03_國教科',
            'D'=>'04_社教科',
            'E'=>'05_體健科',
            'F'=>'06_學特科',
            'G'=>'07_體設科',
            'H'=>'08_幼教科',
            'I'=>'09_縣網中心',
        ];
        $folder = storage_path('app/public/open_files');
        if (!File::exists($folder)) {
            mkdir($folder);
        }

        foreach($sections as $k=>$v){
            \App\Upload::create([
                'name' => $v,
                'type' => 1,
                'user_id'=>1,
                'created_at'=>now(),
                'updated_at'=>now(),
            ]);

            $folder = storage_path('app/public/open_files/'.$v);
            if (!File::exists($folder)) {
                mkdir($folder);
            }

        }



    }
}
