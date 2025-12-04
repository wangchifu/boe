<?php
//學校管理可用
Route::group(['middleware' => 'school_admin'],function(){
    //列出學校帳號
    Route::get('school_acc', 'SchoolController@index')->name('school_acc.index');
    //列出所有管理學校的權限名單
    Route::get('school_acc/list', 'SchoolController@list')->name('school_acc.list');
    Route::get('school_acc/{id}/power_remove', 'SchoolController@power_remove')->name('school_acc.power_remove');
    //修改帳號
    Route::get('school_acc/{user}/edit', 'SchoolController@edit')->name('school_acc.edit');
    Route::post('school_acc/{user}/update', 'SchoolController@update')->name('school_acc.update');
    Route::get('school_acc/{user}/destroy', 'SchoolController@destroy')->name('school_acc.destroy');
    Route::get('school_acc/{user}/reback', 'SchoolController@reback')->name('school_acc.reback');

    Route::patch('school_report/{report_school}/back', 'SchoolReportController@back')->name('school_report.back');
    Route::patch('school_report/{report_school}/delay', 'SchoolReportController@delay')->name('school_report.delay');
    Route::patch('school_report/{report_school}/cancel', 'SchoolReportController@cancel')->name('school_report.cancel');
    Route::patch('school_report/{report_school}/passing', 'SchoolReportController@passing')->name('school_report.passing');

    Route::post('school_acc/other', 'SchoolController@other')->name('school_acc.other');
    Route::post('school_acc/store_other', 'SchoolController@store_other')->name('school_acc.store_other');

    //學校簡介
    Route::get('school_introduction', 'SchoolController@school_introduction')->name('school_introduction.index');
    Route::post('school_introduction_store', 'SchoolController@school_introduction_store')->name('school_introduction.store');
});
