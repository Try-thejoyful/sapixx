<?php
return [
    //App名称
    'name'               => '工单宝',
    //App描述(40个字以内)
    'about'              => "针对3C/物业巡检行业的智能售后工单管理系统,覆盖巡检报修、工单派单、设备备件管理等售后服务景。",
    //官网网站(可留空)
    'uri'                => 'https://www.sapixx.com',
    //版本号
    'var'                => '1.0.0',
    //(可留空)检查版本API 返回JSON格式,{message:"SAPI++v2.1.3",code:200}
    'check_var'          => '',  
    //是否微信开发平台App 
    'is_open_wechat'     => false,
    //is_open_wechat设置为true 必须设置本项未开放平台平台模板ID
    'open_wechat_tpl_id' => 1,
    //是否有管理端
    'is_admin'           => false,
    //微信支付
    'is_wechatpay'       => true,
    //支付宝
    'is_alipay'          => false,
    //App类型(web|app|wechatmp|wechatapp|alipayapp|douyinapp)
    'types'              => 'wechatapp',
];