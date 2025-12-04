<?php

//科室管理者及admin1~admin9
Route::group(['middleware' => 'section_admin'],function(){
    //成員管理
    Route::get('my_section/admin', 'MySectionController@admin')->name('my_section.admin');
    Route::get('my_section/{user}/agree', 'MySectionController@agree')->name('my_section.agree');
    Route::get('my_section/{user}/disagree', 'MySectionController@disagree')->name('my_section.disagree');

    Route::get('my_section/{user}/remove', 'MySectionController@remove')->name('my_section.remove');

    Route::get('my_section/power', 'MySectionController@power')->name('my_section.power');
    Route::post('my_section/power_update1', 'MySectionController@power_update1')->name('my_section.power_update1');
    Route::post('my_section/power_update2', 'MySectionController@power_update2')->name('my_section.power_update2');
    Route::get('my_section/{id}/power_remove', 'MySectionController@power_remove')->name('my_section.power_remove');

    Route::get('my_section/member', 'MySectionController@member')->name('my_section.member');
    Route::post('my_section/update', 'MySectionController@member_update')->name('my_section.member_update');
    Route::post('my_section/update2', 'MySectionController@member_update2')->name('my_section.member_update2');

    //科室頁面介紹
    Route::get('introduction/organization', 'IntroductionController@organization')->name('introductions.organization');
    Route::get('introduction/people', 'IntroductionController@people')->name('introductions.people');
    Route::get('introduction/site', 'IntroductionController@site')->name('introductions.site');
    Route::post('introduction', 'IntroductionController@store')->name('introductions.store');
    Route::get('introduction/section_page_add', 'IntroductionController@section_page_add')->name('introductions.section_page_add');
    Route::post('introduction/section_page_store', 'IntroductionController@section_page_store')->name('introductions.section_page_store');
    Route::get('introduction/section_page/{section_page}', 'IntroductionController@section_page')->name('introductions.section_page');
    Route::get('introduction/section_page_del/{section_page}', 'IntroductionController@section_page_del')->name('introductions.section_page_del');
    Route::post('introduction/section_page_update/{section_page}', 'IntroductionController@section_page_update')->name('introductions.section_page_update');

    //刪除跑馬燈
    Route::get('marquees/{marquee}/delete' , 'MarqueeController@delete')->name('marquees.delete');
});
