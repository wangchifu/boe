<?php
/**
Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
    \UniSharp\LaravelFilemanager\Lfm::routes();
    });
*/
//使用者可用
Route::group(['middleware' => 'auth'],function(){
//結束模擬
    Route::get('sims/impersonate_leave', 'SimulationController@impersonate_leave')->name('sims.impersonate_leave');

    //下載資料填報附檔
    Route::get('edu_report/{id}/{filename}/download', 'EduReportController@download')->name('edu_report.download');

    //報錯
    Route::get('wrench/index', 'WrenchController@index')->name('wrench.index');
    Route::post('wrench/store', 'WrenchController@store')->name('wrench.store');
    Route::get('wrench/download/{wrench_id}/{filename}', 'WrenchController@download')->name('wrench.download');

    //常見問題集
    Route::get('questions/index', 'HomeController@questions')->name('questions.index');
    Route::get('questions/about', 'HomeController@about')->name('questions.about');

    Route::get('user_reads/{no_read_sp}', 'HomeController@user_reads')->name('user_reads');

    Route::get('user/edit_title', 'HomeController@edit_title')->name('edit_title');
    Route::patch('user/update_title', 'HomeController@update_title')->name('update_title');
});
