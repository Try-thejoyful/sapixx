<?php
// +----------------------------------------------------------------------
// | 应用设置
// +----------------------------------------------------------------------

return [
    // 应用地址
    'app_host'         => env('app.host', ''),
    // 应用的命名空间
    'app_namespace'    => '',
    // 是否启用路由
    'with_route'       => true,
    // 是否启用事件
    'with_event'       => true,
    //开启应用快速访问(某个应用不存在访问默认应用的路由)
    'app_express'      => true,
    // 默认应用
    'default_app'      => 'common',
    // 默认时区
    'default_timezone' => 'Asia/Shanghai',
    // 应用映射（自动多应用模式有效）
    'app_map'          => ['system' => 'common'],
    // 域名绑定（自动多应用模式有效）
    'domain_bind'      => [],
    // 禁止URL访问的应用列表（自动多应用模式有效）
    'deny_app_list'    => [],
    //返回类型
    'default_ajax_return'   => 'json',
    'default_return_type'   => 'html',
    // 异常页面的模板文件
    'exception_tmpl'   => app()->getBasePath().'common/view/exception/exception_tmpl.html',
    //跳转提示
    'return_tmpl'      => app()->getBasePath().'common/view/exception/result.html',
    //提示并调整
    'jump_tmpl'        => app()->getBasePath().'common/view/exception/jump.html',
    // 错误显示信息,非调试模式有效
    'error_message'    => '页面错误！请稍后再试～',
];
