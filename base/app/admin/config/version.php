<?php

declare(strict_types=1);
return [
    //Appname
    'name'               => 'SAPI++ @ Platform',
    //App描述
    'about'              => "SAPI++ — a minimalist enterprise SaaS application engine",
    //版本号
    'var'                => '2.0.0',
    //是否微信开发平台App 
    'is_open_wechat'     => false,
    //is_open_wechat设置为true 必须设置本项为开放平台平台模板ID
    'open_wechat_tpl_id' => 1,
    //是否有管理端
    'is_admin'           => true,
    //WeChat Pay
    'is_wechatpay'       => true,
    //Alipay
    'is_alipay'          => false,
    //App类型(web|app|wechatmp|wechatapp|alipayapp|douyinapp)
    'types'              => 'web'
];