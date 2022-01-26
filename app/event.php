<?php
/**
 * @copyright   Copyright (c) 2018 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 事件定义文件
 */
return [

    'bind' => [

    ],

    'listen' => [
        'AppInit'   => ['\app\common\command\event\InitApp'],
        'HttpRun'   => [],
        'HttpEnd'   => [],
        'LogLevel'  => [],
        'LogWrite'  => [],
    ],

    'subscribe' => [
        '\app\common\command\event\Menu',   //菜单
        '\app\common\command\event\Payment' //支付
    ],
];