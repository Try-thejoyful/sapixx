<?php
/**
 * 租户端管理菜单
 */
declare(strict_types=1);

return [
    [
        'name' => 'About app',
        'icon' => 'info-square',
        'menu' => [
            ['name' =>'Account permissions','url'=> (string)url('acl/index')],
            ['name' =>'Member management','url'=> (string)url('user/index')],
            ['name' =>'About app','url'=> (string)url('apps/index')],
        ]
    ] 
];