<?php
//教育處可用
Route::group(['middleware' => 'edu'],function(){
//選填我的科室
    Route::get('my_section', 'MySectionController@index')->name('my_section.index');
    Route::patch('my_section/{user}', 'MySectionController@update')->name('my_section.update');

//出現新增公告的表單
    Route::get('posts/create', 'PostsController@create')->name('posts.create');
//實際post儲存公告資料
    Route::post('posts/store', 'PostsController@store')->name('posts.store');
//出現要修改的指定公告
    Route::get('posts/{post}/edit', 'PostsController@edit')->name('posts.edit');
//送出要修改的指定公告內容
    Route::patch('posts/{post}/update', 'PostsController@update')->name('posts.update');
//刪除指定的公告
    Route::delete('posts/{post}/delete', 'PostsController@destroy')->name('posts.destroy');
//作廢指定的公告
    Route::patch('posts/{post}/obsolete', 'PostsController@obsolete')->name('posts.obsolete');
//再次送審
    Route::patch('posts/{post}/resend', 'PostsController@resend')->name('posts.resend');
//催收公告
    Route::patch('posts/{post}/signedquickly', 'PostsController@signedquickly')->name('posts.signedquickly');


//審核中
    Route::get('posts/reviewing', 'PostsController@reviewing')->name('posts.reviewing');
//已讀未審
    Route::get('posts/reading', 'PostsController@reading')->name('posts.reading');
//顯示通過的公告
    Route::get('posts/passing', 'PostsController@passing')->name('posts.passing');
//顯示本科室內的全數公告
    Route::get('posts/section_all', 'PostsController@section_all')->name('posts.section_all');
    Route::post('posts/do_search_in_section', 'PostsController@do_search_in_section')->name('posts.do_search_in_section');
    Route::get('posts/{want}/all_search_in_section', 'PostsController@all_search_in_section')->name('posts.all_search_in_section');
    Route::get('posts/all', 'PostsController@all')->name('posts.all');
    Route::post('posts/do_search', 'PostsController@do_search')->name('posts.do_search');
    Route::get('posts/{want}/all_search', 'PostsController@all_search')->name('posts.all_search');
    Route::post('posts/select_category', 'PostsController@select_category')->name('posts.select_category');
    Route::get('posts/{category}/all_category', 'PostsController@all_category')->name('posts.all_category');
    Route::post('posts/select_situation', 'PostsController@select_situation')->name('posts.select_situation');
    Route::get('posts/{situation}/all_situation', 'PostsController@all_situation')->name('posts.all_situation');
    Route::get('posts/{user_id}/all_user_id', 'PostsController@all_user_id')->name('posts.all_user_id');
//秀行程中的公告
    Route::get('posts/show_doing_post/{post}', 'PostsController@show_doing_post')->name('posts.show_doing_post');
    Route::get('posts/show_doing_post_print/{post}', 'PostsController@show_doing_post_print')->name('posts.show_doing_post_print');

//顯示退回的公告
    Route::get('posts/backing', 'PostsController@backing')->name('posts.backing');

    //刪除指定公告的附件
    Route::get('posts/{id}/{filename}/del_att', 'PostsController@del_att')->name('posts.del_att');
//刪除指定公告的圖片
    Route::get('posts/{id}/{filename}/del_img', 'PostsController@del_img')->name('posts.del_img');

    //複製公告
    Route::get('posts/{post}/copy', 'PostsController@copy')->name('posts.copy');

    //資料填報
    Route::get('edu_report', 'EduReportController@index')->name('edu_report.index');
    Route::get('edu_report/create', 'EduReportController@create')->name('edu_report.create');
    //Route::post('edu_report/add_one', 'EduReportController@add_one')->name('edu_report.add_one');
    //Route::post('edu_report/add_one_school', 'EduReportController@add_one_school')->name('edu_report.add_one_school');
    Route::post('edu_report/store', 'EduReportController@store')->name('edu_report.store');
    Route::get('edu_report/{report}/edit', 'EduReportController@edit')->name('edu_report.edit');
    Route::get('edu_report/{id}/{filename}/delete_file', 'EduReportController@delete_file')->name('edu_report.delete_file');
    Route::get('edu_report/{report}/show', 'EduReportController@show')->name('edu_report.show');
    Route::get('edu_report/{report}/date_late', 'EduReportController@date_late')->name('edu_report.date_late');
    Route::patch('edu_report/{report}/save_date_late', 'EduReportController@save_date_late')->name('edu_report.save_date_late');
    Route::get('edu_report/{report}/result', 'EduReportController@result')->name('edu_report.result');
    Route::get('edu_report/{report}/result2', 'EduReportController@result2')->name('edu_report.result2');
    Route::patch('edu_report/{report}/update', 'EduReportController@update')->name('edu_report.update');
    //增加附件
    //Route::post('edu_report/add_file', 'EduReportController@add_file')->name('edu_report.add_file');
    //刪除附件
    Route::get('edu_report/{id}/{file}/del_file', 'EduReportController@del_file')->name('edu_report.del_file');
    Route::delete('edu_report/{report}/destroy', 'EduReportController@destroy')->name('edu_report.destroy');
    //Route::get('edu_report/{question}/question_destroy', 'EduReportController@question_destroy')->name('edu_report.question_destroy');
    //Route::get('edu_report/{report}/{school_id}/school_destroy', 'EduReportController@school_destroy')->name('edu_report.school_destroy');
    Route::get('edu_report/passing', 'EduReportController@passing')->name('edu_report.passing');
    //再次送審
    Route::patch('edu_report/{report}/resend', 'EduReportController@resend')->name('edu_report.resend');

    //下載excel
    Route::get('edu_report/{report}/export', 'EduReportController@export')->name('edu_report.export');

    //作廢
    Route::get('edu_report/{report}/obsolete', 'EduReportController@obsolete')->name('edu_report.obsolete');
    Route::get('edu_report/{report}/copy', 'EduReportController@copy')->name('edu_report.copy');

    //催促公告
    Route::post('edu_report/post', 'EduReportController@post')->name('edu_report.post');

    //退回學校的填報
    Route::get('edu_report/{report_school}/set_back', 'EduReportController@set_back')->name('edu_report.set_back');
    Route::get('edu_report/{report_school}/set_null', 'EduReportController@set_null')->name('edu_report.set_null');


    //掛載檔案
    Route::get('introduction/upload/{path?}', 'IntroductionController@upload')->name('introductions.upload');
    //修改名稱
    Route::get('introduction/{upload}/{path}/upload_edit', 'IntroductionController@upload_edit')->name('introductions.upload_edit');
    Route::post('introduction/upload_store_name', 'IntroductionController@upload_store_name')->name('introductions.upload_store_name');

    //公開文件
    Route::get('open_files_delete/{path}' , 'IntroductionController@delete')->name('open_files.delete');
    Route::post('open_files_create_folder' , 'IntroductionController@create_folder')->name('open_files.create_folder');
    Route::post('open_files_create_url' , 'IntroductionController@create_url')->name('open_files.create_url');
    Route::post('open_files_upload_file' , 'IntroductionController@upload_file')->name('open_files.upload_file');

    //跑馬燈
    Route::get('marquees' , 'MarqueeController@index')->name('marquees.index');
    Route::get('marquees/create' , 'MarqueeController@create')->name('marquees.create');
    Route::post('marquees' , 'MarqueeController@store')->name('marquees.store');
    Route::get('marquees/{marquee}/edit' , 'MarqueeController@edit')->name('marquees.edit');
    Route::patch('marquees/{marquee}/update' , 'MarqueeController@update')->name('marquees.update');
    Route::delete('marquees/{marquee}/destroy' , 'MarqueeController@destroy')->name('marquees.destroy');
});
