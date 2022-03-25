<?php
//中间件配置
return [
    'alias' => [
        'admin'   => base\middleware\Admin::class,  //超管控制器中间件
        'tenant'  => base\middleware\Tenant::class, //租户控制器中间件
        'web'     => base\middleware\Web::class,    //无限制控制器中间件
        'wechat'  => base\middleware\Wechat::class, //微信控制器中间件
        'api'     => base\middleware\Api::class,    //API控制器中间件
        'apiToken' => [
            base\middleware\Api::class,
            base\middleware\ApiToken::class
        ]
    ],
    //优先级设置
    'priority' => [
        think\middleware\AllowCrossDomain::class,
        think\middleware\SessionInit::class
    ]
];
