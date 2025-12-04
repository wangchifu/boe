<?php
//學校簽收填報者可用
Route::group(['middleware' => 'school_sign'], function () {
    //顯示簽收公告
    Route::get('posts/showSigned', 'PostsController@showSigned')->name('posts.showSigned');
    Route::get('posts/show_not_Signed', 'PostsController@show_not_Signed')->name('posts.show_not_Signed');
    Route::get('posts/show_quick_Signed', 'PostsController@show_quick_Signed')->name('posts.show_quick_Signed');
    Route::get('posts/show_person_Signed', 'PostsController@show_person_Signed')->name('posts.show_person_Signed');
    //列印簽收公告
    Route::get('posts/{post}/showSigned_print', 'PostsController@showSigned_print')->name('posts.showSigned_print');
    Route::get('posts/{post}/showSigned_print2', 'PostsController@showSigned_print2')->name('posts.showSigned_print2');
    Route::get('posts/{post}/showSigned_print3', 'PostsController@showSigned_print3')->name('posts.showSigned_print3');

    //簽收公告路由
    Route::patch('posts/{ps_id}/signed', 'PostsController@signed')->name('posts.signed');
    Route::patch('posts/{ps_id}/signed_at_show', 'PostsController@signed_at_show')->name('posts.signed_at_show');
    Route::post('posts/signed_more', 'PostsController@signed_more')->name('posts.signed_more');
    Route::patch('posts/{ps_id}/signed2', 'PostsController@signed2')->name('posts.signed2');
    Route::patch('posts/{ps_id}/signed3', 'PostsController@signed3')->name('posts.signed3');

    //搜尋公告編號主旨、內文、公告人
    Route::match(['post', 'get'], 'posts/search', 'PostsController@search')->name('posts.search');
    Route::get('posts/search_by_section/{section_id}', 'PostsController@search_by_section')->name('posts.search_by_section');

    //資料填報
    Route::get('school_report', 'SchoolReportController@index')->name('school_report.index');
    Route::get('school_report_not', 'SchoolReportController@not_index')->name('school_report_not.index');
    Route::get('show_person_Signed', 'SchoolReportController@show_person_Signed')->name('school_report.show_person_Signed');
    //搜尋填報編號主旨、內文、公告人
    Route::match(['post', 'get'], 'school_report/search', 'SchoolReportController@search')->name('school_report.search');
    Route::get('school_report/{report_school}/create', 'SchoolReportController@create')->name('school_report.create');
    //20230815取消這功能
    Route::get('school_report/{report_school}/no_report', 'SchoolReportController@no_report')->name('school_report.no_report');
    Route::post('school_report/store', 'SchoolReportController@store')->name('school_report.store');
    Route::get('school_report/{report_school}/show', 'SchoolReportController@show')->name('school_report.show');
    Route::get('school_report/{report_school}/edit', 'SchoolReportController@edit')->name('school_report.edit');
    Route::patch('school_report/update', 'SchoolReportController@update')->name('school_report.update');
    Route::post('school_report/save_temp', 'SchoolReportController@save_temp')->name('school_report.save_temp');
    Route::post('school_report/pull_temp/{report_id}', 'SchoolReportController@pull_temp')->name('school_report.pull_temp');

    //列印資料填報
    Route::get('school_report/{report_school}/print', 'SchoolReportController@print')->name('school_report.print');
});
