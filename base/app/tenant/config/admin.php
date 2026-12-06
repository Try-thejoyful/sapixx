<?php
/**
 * 管理端管理菜单
 */
declare(strict_types=1);

return [
    [
        'name' => 'About app',
        'icon' => 'info-square',
        'menu' => [
            ['name' =>'Permission rules','url'=> (string)url('acl/index')]
        ]
    ] 
];