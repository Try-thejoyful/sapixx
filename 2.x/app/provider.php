<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 系统常用服务
 */
use app\common\command\ExceptionHandle;
use app\common\command\Request;
use app\common\command\provider\Paginator;
use app\common\command\provider\Wechat;
use app\common\command\provider\Sms;
use util\Util,filter\Filter,encrypter\Encrypter,sign\Sign,time\Time;
/**
 * 容器Provider定义文件
 * 只能在全局定义，不支持应用单独定义
 */
return [
    'think\Request'          => Request::class,
    'think\exception\Handle' => ExceptionHandle::class,
    'think\Paginator'        => Paginator::class,
    //常用服务
    'wechat'                 => Wechat::class,      //微信统一服务(包含公众号,小程序,支付,开发平台)
    'sms'                    => Sms::class,         //短信服务
    //其它常用工具
    'util'                   => Util::class,        //常用工具类
    'filter'                 => Filter::class,      //安全过滤
    'strcode'                => Encrypter::class,   //加密解密(DISCUZ提供)
    'sign'                   => Sign::class,         //签名服务
    'time'                   => Time::class         //签名服务
];
