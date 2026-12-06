<?php
/**
 * @copyright 2026 All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @author pillar<ltmn@qq.com>
 * 默认路由配置
 */
declare(strict_types=1);


use think\facade\Route;
//Console
Route::rule('index', 'index/index');
Route::rule('login', 'index/login');
Route::rule('password','index/password');
Route::rule('logout', 'index/logout');
Route::rule('totanent_<id>', 'apps/toTanent');
Route::rule('upload','common/upload');