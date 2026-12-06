<?php

declare(strict_types=1);
return [
    //Appname
    'name'               => 'App Box',
    //App description (up to 40 chars)
    'about'              => "App Box provides centralized management for SAPI++ third-party apps and distributed deployments",
    //官网网站(可留空)
    'uri'                => 'https://www.sapixx.com',
    //版本号
    'var'                => '1.0.0',
    //Hide app settings (true means About app is hidden)
    'is_setting'         => true,
    //是否微信开发平台App 
    'is_open_wechat'     => false,
    //is_open_wechat设置为true 必须设置本项未开放平台平台模板ID
    'open_wechat_tpl_id' => 0,
    //是否有管理端
    'is_admin'           => false,
    //WeChat Pay
    'is_wechatpay'       => false,
    //Alipay
    'is_alipay'          => false,
    //App类型(web|app|wechatmp|wechatapp|alipayapp|douyinapp)
    'types'              => '',
];