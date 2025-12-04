<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
//如果關閉網站
if($_SERVER['REQUEST_URI'] != "/close" and $_SERVER['REQUEST_URI'] != "/login" and $_SERVER['REQUEST_URI'] != "/pic"){
        close_system();
};


Route::get('/', 'HomeController@index')->name('index');
Route::get('/close', 'HomeController@close')->name('close');
Route::get('/home', 'HomeController@index')->name('home');
Route::get('/search', 'HomeController@search')->name('search');
//秀出公告類別的公告
Route::get('bulletin/{category}', 'HomeController@bulletin')->name('bulletin.show');
Route::post('bulletin_search', 'HomeController@bulletin_search')->name('bulletin_search');
Route::get('bulletin_search_result/{category_id}/{want}/result', 'HomeController@bulletin_search_result')->name('bulletin_search_result');

//Auth::routes();
#登入
Route::get('logins', 'Auth\LoginController@logins')->name('logins');
Route::get('login', 'Auth\LoginController@showLoginForm')->name('login');
//Route::post('login', 'Auth\LoginController@login');
Route::post('login', 'Auth\MLoginController@auth')->name('auth');

//認證圖片
Route::get('pic', 'HomeController@pic')->name('pic');

//gsuite登入
//Route::get('glogin', 'GLoginController@showLoginForm')->name('glogin');
//Route::post('glogin', 'GLoginController@auth')->name('gauth');

//openid登入
Route::get('sso', 'OpenIdLoginController@sso')->name('sso');
Route::get('auth/callback', 'OpenIdLoginController@callback')->name('callback');

//rss
Route::get('rss', 'HomeController@rss')->name('rss');

#登出
Route::post('logout', 'Auth\LoginController@logout')->name('logout');
Route::get('get_logout', 'Auth\LoginController@get_logout')->name('get_logout');

#註冊
//Route::get('register', 'Auth\RegisterController@showRegistrationForm')->name('register');
//Route::post('register', 'Auth\RegisterController@register')->name('register.post');

#忘記密碼
//Route::get('password/reset', 'Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
//Route::post('password/email', 'Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
//Route::get('password/reset/{token}', 'Auth\ResetPasswordController@showResetForm')->name('password.reset');
//Route::post('password/reset', 'Auth\ResetPasswordController@reset');

//Route::get('testlogin', 'GLoginController@testlogin')->name('testlogin');

//內容頁面
Route::get('contents/{content}/show', 'ContentController@show')->where('content', '[0-9]+')->name('contents.show');

//相簿
Route::get('photo_albums/guest', 'PhotoAlbumController@guest')->name('photo_albums.guest');
Route::get('photo_albums/{photo_album}/guest_show', 'PhotoAlbumController@guest_show')->name('photo_albums.guest_show');

//已註冊使用者可進入
include('auth.php');

//最高權限管理者
include('admin.php');

//admin1~admin9及有教育處科內一級管理A才可進入
include('section_admin.php');

//教育處身分才可進入
include('edu.php');

//教育處科室內的人，且是一級管理A身分才可進入
include('edu_admin.php');

//學校一級管理A才可進入
include('school_admin.php');

//學校一級簽收B才可進入
include('school_sign.php');

//其他類學校的單位
Route::group(['middleware' => 'school_sign_other'], function () {
    //顯示簽收公告
    Route::get('posts/showSigned_other', 'PostsController@showSigned_other')->name('posts.showSigned_other');
    //簽收公告路由
    Route::patch('posts/{ps_id}/signed_other', 'PostsController@signed_other')->name('posts.signed_other');
    //其他單位人員管理
    Route::get('posts/people_other', 'PostsController@people_other')->name('posts.people_other');
    Route::post('posts/people_add', 'PostsController@people_add')->name('posts.people_add');
    Route::get('posts/{user}/people_remove', 'PostsController@people_remove')->name('posts.people_remove');
});
//顯示最新公告列表，暫時沒用到先註解掉
//Route::get('posts', 'PostsController@index')->name('posts.index');

//秀出指定的公告
Route::get('posts/{post}/{ps_id?}', 'PostsController@show')->name('posts.show');
Route::get('posts_print/{post}', 'PostsController@print')->name('posts.print');

//下載檔案
Route::get('download/{id}/{filename}', 'PostsController@download')->name('posts.download');

//顯示上傳的圖片
Route::get('img/{file_path}', 'PostsController@getImg')->name('posts.img');
//下載圖片
Route::get('downloadimage/{id}/{filename}', 'PostsController@downloadimage')->name('posts.downloadimage');

//各科室介紹
Route::get('introduction/{type}/show/{section_id}', 'IntroductionController@show')->name('introductions.show');
Route::get('introduction/{type}/show2/{section_id}', 'IntroductionController@show2')->name('introductions.show2');
Route::get('introduction/{section_id}/section_page_show/{section_page}', 'IntroductionController@section_page_show')->name('introductions.section_page_show');

//學校介紹
Route::get('school/school_map', 'SchoolController@school_map')->name('introductions.school_map');
Route::get('school/school_list', 'SchoolController@school_list')->name('introductions.school_list');
Route::get('school/{code_no}/school_show', 'SchoolController@school_show')->name('introductions.school_show');

//檔案下載
Route::get('open_file/{path?}', 'IntroductionController@show_download')->name('introductions.show_download');
Route::get('open_files_download/{path}', 'IntroductionController@download')->name('open_files.download');