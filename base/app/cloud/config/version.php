<?php

declare(strict_types=1);
return [
    //应用名称
    'name'               => '应用盒子',
    //应用描述(40个字以内)
    'about'              => "应用盒子是SAPI++与第三方应用或分布式部署提供集中管理服务",
    //官网网站(可留空)
    'uri'                => 'https://www.sapixx.com',
    //版本号
    'var'                => '1.0.0',
    //是否隐藏应用设置(true)表示不显示关于应用
    'is_setting'         => true,
    //是否微信开发平台应用 
    'is_open_wechat'     => false,
    //is_open_wechat设置为true 必须设置本项未开放平台平台模板ID
    'open_wechat_tpl_id' => 0,
    //是否有管理端
    'is_admin'           => false,
    //微信支付
    'is_wechatpay'       => false,
    //支付宝
    'is_alipay'          => false,
    //应用类型(web|app|wechatmp|wechatapp|alipayapp|douyinapp)
    'types'              => '',
];