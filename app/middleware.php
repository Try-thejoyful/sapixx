<?php
/**
 * @copyright   Copyright (c) 2022  All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @author: pillar <ltmn@qq.com>
 * 全局中间件定义文件
 */
return [
    // Session初始化
    \think\middleware\SessionInit::class,
    //跨域请求支持
    \base\constant\InitCross::class,
];
