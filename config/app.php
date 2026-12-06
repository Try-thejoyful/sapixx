<?php
// +----------------------------------------------------------------------
// | App设置
// +----------------------------------------------------------------------
return [
    // App地址
    'app_host'         => env('app.host', ''),
    // App的命名空间
    'app_namespace'    => '',
    // 是否启用路由
    'with_route'       => true,
    // 是否启用事件
    'with_event'       => true,
    //App不存在的时候，直接访问默认App的路由
    'app_express'     =>  false,
    // 默认App
    'default_app'     => 'tenant',
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',
    // App映射（自动多App模式有效）
    'app_map'          => [],
    // 域名绑定（自动多App模式有效）
    'domain_bind'      => [],
    // 禁止URL访问的App list（自动多App模式有效）
    'deny_app_list'    => [],
    //AJAX默认类型
    'default_ajax_return'  => 'json',
    //默认返回类型
    'default_return_type'  => 'html',
    // 异常页面的模板文件
    'exception_tmpl'   => app()->getRootPath() . 'base/view/500.html',
    //跳转提示
    'return_tmpl'      => app()->getRootPath() . 'base/view/result.html',
    //提示并跳转
    'jump_tmpl'        => app()->getRootPath() . 'base/view/jump.html',
    //404错误模板
    'http_exception_template'    =>  [
        404 =>  app()->getRootPath() . 'base/view/404.html',
        403 =>  app()->getRootPath() . 'base/view/jump.html',
    ],
    // 显示错误Message
    'show_error_msg'   => true,
    // Error message shown when debug is off
    'error_message'    => 'The requested URL was not found',
];
