<?php
/**
 * 租户端管理菜单
 */
declare(strict_types=1);

return [
    [
        'name' => 'Activate app',
        'icon' => 'info-square',
        'menu' => [
            ['name' =>'App store','url'=> (string)url('store/index')],
            ['name' =>'Account top-up','url'=> (string)url('account/recharge')],
            ['name' =>'My account','url'=> (string)url('account/index')],
        ]
    ]
];