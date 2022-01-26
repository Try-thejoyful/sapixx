<?php
/**
 * @copyright   Copyright (c) 2018 http://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 默认路由配置
 */
use think\facade\Route;
//后台
Route::group('admin',function () {
    Route::rule('/','system/admin.index/index');
    Route::rule('/menu', 'system/admin.index/menu');
    Route::rule('/login', 'system/admin.index/login');
    Route::rule('/logout', 'system/admin.index/logout');
    Route::rule('/password', 'system/admin.index/password');
    Route::rule('/files', 'system/admin.common/selectFiles');
});
//控制台
Route::group('passport',function () {
    Route::rule('/','system/passport.index/index');
    Route::rule('/menu', 'system/passport.index/menu');
    Route::rule('/member', 'system/passport.member/index');
    Route::rule('/files', 'system/passport.common/selectFiles');
    Route::rule('/qqlbs', 'system/passport.common/qqlbs');
    Route::rule('/store', 'system/passport.store/index');
});
//公共也
Route::rule('/logout','system/passport.login/logout');
Route::rule('/login','system/passport.login/index');
Route::rule('/reg','system/passport.login/reg');
Route::rule('/getpasspord', 'system/passport.login/getpassword');