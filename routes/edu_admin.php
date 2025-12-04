<?php
//教育處科室長官可用
Route::group(['middleware' => 'edu_admin'],function(){
    //公告審查
    Route::get('posts/review', 'PostsController@review')->name('posts.review');
    //退回指定的公告內容
    Route::patch('posts/{post}/return', 'PostsController@return')->name('posts.return');
    //核准指定的公告內容
    Route::get('posts/{post}/approve', 'PostsController@approve')->name('posts.approve');
    //將核准的公告寫到Post_schools資料表
    Route::post('posts/{post}/addPostSchools', 'PostsController@addPostSchools')->name('posts.addPostSchools');

    //修改的指定公告
    Route::get('posts/{id}/eduadminedit', 'PostsController@eduadminedit')->name('posts.eduadminedit');
    //實際儲存修改好的公告資料
    Route::patch('posts/{id}/eduadminupdate', 'PostsController@eduadminupdate')->name('posts.eduadminupdate');

    //資料填報審查
    Route::get('reports/review', 'EduReportController@review')->name('reports.review');
    //退回指定的公告內容
    Route::patch('reports/{report}/return', 'EduReportController@return')->name('reports.return');
    //核准指定的公告內容
    Route::patch('reports/{report}/approve', 'EduReportController@approve')->name('reports.approve');

    //審核者可看
    Route::get('reports/section_all', 'EduReportController@section_all')->name('reports.section_all');


});
