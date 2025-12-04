<?php
//最高管理者可用
Route::group(['middleware' => 'admin'],function(){
    //系統公告
    Route::get('system_posts/index','HomeController@system_posts_index')->name('system_posts.index');
    Route::get('system_posts/create','HomeController@system_posts_create')->name('system_posts.create');
    Route::post('system_posts/store','HomeController@system_posts_store')->name('system_posts.store');
    Route::get('system_posts/edit/{system_post}','HomeController@system_posts_edit')->name('system_posts.create');
    Route::patch('system_posts/update/{system_post}','HomeController@system_posts_update')->name('system_posts.update');
    Route::get('system_posts/destroy/{system_post}','HomeController@system_posts_destroy')->name('system_posts.destroy');

    //刪除公告及填報
    Route::get('clean_data','HomeController@clean_data')->name('system_posts.clean_data');
    Route::post('clean_post','HomeController@clean_post')->name('system_posts.clean_post');
    Route::post('clean_report','HomeController@clean_report')->name('system_posts.clean_report');

    Route::get('close_system','HomeController@close_system')->name('close_system');

    //log
    Route::get('logs','HomeController@log')->name('logs');

    //變更local使用者密碼
    Route::get('reback_password/{user}','HomeController@reback_password')->name('reback_password');

    //相關連結
    Route::get('links', 'LinksController@index')->name('links.index');
    Route::get('links/create', 'LinksController@create')->name('links.create');
    Route::post('links', 'LinksController@store')->name('links.store');
    Route::delete('links/{link}', 'LinksController@destroy')->name('links.destroy');
    Route::get('links/{link}/edit', 'LinksController@edit')->name('links.edit');
    Route::patch('links/{link}', 'LinksController@update')->name('links.update');

    //其他連結
    Route::get('others', 'OthersController@index')->name('others.index');
    Route::get('others/create', 'OthersController@create')->name('others.create');
    Route::post('others', 'OthersController@store')->name('others.store');
    Route::delete('others/{other}', 'OthersController@destroy')->name('others.destroy');
    Route::get('others/{other}/edit', 'OthersController@edit')->name('others.edit');
    Route::patch('others/{other}', 'OthersController@update')->name('others.update');


    Route::get('admin/user', 'AdminsController@user')->name('admins.user');
    Route::get('admin/user/{user}/edit', 'AdminsController@user_edit')->name('admins.user_edit');
    Route::patch('admin/user/{user}/update', 'AdminsController@user_update')->name('admins.user_update');
    Route::delete('admin/user/{user}/destroy','AdminsController@user_destroy')->name('admins.user_destroy');
    Route::get('admin/user/{user}/reback','AdminsController@user_reback')->name('admins.user_reback');

    //模擬登入
    Route::get('sims/index' , 'SimulationController@index')->name('sims.index');
    Route::get('sims/{group_id}/group' , 'SimulationController@group')->name('sims.group');
    Route::get('sims/{user}/impersonate', 'SimulationController@impersonate')->name('sims.impersonate');
    Route::match(['post','get'],'sims','SimulationController@search')->name('sims.search');
    Route::get('sims/check' , 'SimulationController@check')->name('sims.check');

    //教育處介紹
    Route::get('introduction/index', 'IntroductionController@index')->name('introductions.index');
    Route::get('introduction/{type}/admin_organization', 'IntroductionController@admin_organization')->name('introductions.admin_organization');
    Route::get('introduction/{type}/admin_people', 'IntroductionController@admin_people')->name('introductions.admin_people');
    Route::get('introduction/{type}/admin_people2', 'IntroductionController@admin_people2')->name('introductions.admin_people2');
    Route::get('introduction/{type}/admin_site', 'IntroductionController@admin_site')->name('introductions.admin_site');
    Route::post('introduction/admin/store', 'IntroductionController@admin_store')->name('introductions.admin_store');
    Route::post('introduction/admin/store2', 'IntroductionController@admin_store2')->name('introductions.admin_store2');


    //管理員回覆
    Route::post('wrench/reply', 'WrenchController@reply')->name('wrench.reply');
    Route::get('wrench/set_show/{wrench}', 'WrenchController@set_show')->name('wrench.set_show');
    Route::get('wrench/destroy/{wrench}', 'WrenchController@destroy')->name('wrench.destroy');

    //特殊處理
    Route::get('special','HomeController@special')->name('special');
    Route::post('special_post','HomeController@special_post')->name('special.post');
    Route::post('special_post_delete','HomeController@special_post_delete')->name('special.post_delete');
    Route::patch('special_post_update/{post}','HomeController@special_post_update')->name('special.post_update');

    Route::post('special_report','HomeController@special_report')->name('special.report');
    Route::post('special_report_delete','HomeController@special_report_delete')->name('special.report_delete');
    Route::patch('special_report_update/{report}','HomeController@special_report_update')->name('special.report_update');
    Route::patch('special_question_update','HomeController@special_question_update')->name('special.question_update');    

});

//系統管理者、科室管理者
Route::group(['middleware' => 'all_admin'],function(){
    //上傳圖片
    //Route::get('/laravel-filemanager', '\UniSharp\LaravelFilemanager\Controllers\LfmController@show');
    //Route::post('/laravel-filemanager/upload', '\UniSharp\LaravelFilemanager\Controllers\UploadController@upload');
    Route::group(['prefix' => 'laravel-filemanager'], function () {
        \UniSharp\LaravelFilemanager\Lfm::routes();
    });

    //更改密碼
    Route::get('edit_password','HomeController@edit_password')->name('edit_password');
    Route::patch('update_password','HomeController@update_password')->name('update_password');

    //橫幅廣告
    Route::get('title_image','HomeController@title_image')->name('title_image');
    Route::post('title_image_add','HomeController@title_image_add')->name('title_image_add');
    Route::get('title_image_del/{title_image}','HomeController@title_image_del')->name('title_image_del');
    Route::get('title_image_edit/{title_image}','HomeController@title_image_edit')->name('title_image_edit');
    Route::post('title_image_update/{title_image}','HomeController@title_image_update')->name('title_image_update');

    //選單連結
    Route::get('menu','HomeController@menu')->name('menu');
    Route::get('menu/create','HomeController@menu_create')->name('menu_create');
    Route::post('menu_add','HomeController@menu_add')->name('menu_add');
    Route::get('menu_edit/{menu}','HomeController@menu_edit')->name('menu_edit');
    Route::post('menu_update/{menu}','HomeController@menu_update')->name('menu_update');
    Route::get('menu_del/{menu}','HomeController@menu_del')->name('menu_del');

    //內容管理
    Route::get('contents', 'ContentController@index')->name('contents.index');
    Route::get('contents/create', 'ContentController@create')->name('contents.create');
    Route::post('contents/store', 'ContentController@store')->name('contents.store');
    Route::post('contents/{content}', 'ContentController@destroy')->name('contents.destroy');
    Route::get('contents/{content}/edit', 'ContentController@edit')->name('contents.edit');
    Route::post('contents/{content}/update', 'ContentController@update')->name('contents.update');

    //album
    Route::get('photo_albums', 'PhotoAlbumController@index')->name('photo_albums.index');
    Route::get('photo_albums/create', 'PhotoAlbumController@create')->name('photo_albums.create');
    Route::post('photo_albums/store', 'PhotoAlbumController@store')->name('photo_albums.store');
    Route::get('photo_albums/{photo_album}/show', 'PhotoAlbumController@show')->name('photo_albums.show');
    Route::post('photo_albums/{photo_album}/store_photo', 'PhotoAlbumController@store_photo')->name('photo_albums.store_photo');
    Route::get('photo_albums/{photo_album}/delete', 'PhotoAlbumController@delete')->name('photo_albums.delete');
    Route::get('photo_albums/{photo_album}/edit', 'PhotoAlbumController@edit')->name('photo_albums.edit');
    Route::post('photo_albums/{photo_album}/update', 'PhotoAlbumController@update')->name('photo_albums.update');
    //Route::get('photo_albums/{photo}/edit_photo', 'PhotoAlbumController@edit_photo')->name('photo_albums.edit_photo');
    //Route::post('photo_albums/{photo}/update_photo', 'PhotoAlbumController@update_photo')->name('photo_albums.update_photo');
    Route::get('photo_albums/{photo}/delete_photo', 'PhotoAlbumController@delete_photo')->name('photo_albums.delete_photo');
});
