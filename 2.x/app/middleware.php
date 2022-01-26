<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 全局中间件定义文件
 */
return [
    // Session初始化
    \think\middleware\SessionInit::class,
    //跨域请求支持
    \think\middleware\AllowCrossDomain::class,
    // 全局请求缓存
    // \think\middleware\CheckRequestCache::class,
    //表单令牌
    // \think\middleware\FormTokenCheck::class,
    //API入口路由设置
     \app\common\command\middleware\ApiRoute::class,
];
