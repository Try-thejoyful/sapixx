<?php
// 中间件配置
return [
    // 别名或分组
    'alias' => [
        'web'     => app\common\command\middleware\Web::class,
        'admin'   => app\common\command\middleware\Admin::class,
        'manage'  => app\common\command\middleware\Manage::class,
        'api'     => app\common\command\middleware\Api::class,
        'apiAuth' => [
            app\common\command\middleware\Api::class,
            app\common\command\middleware\ApiAuth::class
        ],
    ],

    // 优先级设置，此数组中的中间件会按照数组中的顺序优先执行
    'priority' => [
        think\middleware\AllowCrossDomain::class,
        think\middleware\SessionInit::class,
        app\common\command\middleware\ApiRoute::class,
        app\common\command\middleware\Sapixx::class,
        app\common\command\middleware\Api::class,
        app\common\command\middleware\ApiUser::class,
    ],
];
