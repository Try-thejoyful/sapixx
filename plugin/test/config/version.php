<?php
return [
    //应用名称
    'name'               => 'Plugin demo',
    //应用描述(40个字以内)
    'about'              => "SAPI++ is a SaaS app framework; this demo helps you get started quickly",
    //官网网站(可留空)
    'uri'                => 'https://www.sapixx.com',
    //版本号
    'var'                => '1.0.0',
    //是否有管理端
    'is_admin'           => true,
    //入口是否在siderBar,开启后tenant.php菜单(按二维数组设置)
    'siderbar'          => [
        'name' => 'Demo',
        'icon' => 'terminal-plus', 
    ],
    //开启关联扩展,开启后必须先开通关联扩展才能开通当前扩展
    'together'         => [],   //['plugin1','plugin2']
];