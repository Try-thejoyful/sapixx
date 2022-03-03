<?php
// 中间件配置
return [
    // 别名或分组
    'alias' => [
        'web'     => base\middleware\Web::class,  //无限制控制器中间件
        'admin'   => base\middleware\Admin::class, //超管控制器中间件
        'tenant'  => base\middleware\Tenant::class, //租户控制器中间件
        'api'     => base\middleware\Api::class,    //API控制器中间件
        'wechat'  => base\middleware\Wechat::class  //微信公众号控制器
    ],
    // 优先级设置，此数组中的中间件会按照数组中的顺序优先执行
    'priority' => [
        think\middleware\AllowCrossDomain::class,
        think\middleware\SessionInit::class,
        base\middleware\Route::class,
        base\middleware\Api::class
    ]
];
