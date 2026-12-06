<?php
/**
 * 管理端管理菜单
 */
declare(strict_types=1);

return [
    [
        'name' => 'Tenant management',
        'icon' => 'inboxes',
        'menu' => [
            ['name' => 'Tenant list', 'url' => (string)url('tenant/index')],
            ['name' => 'Tenant apps', 'url' => (string)url('apps/index')],
        ]
    ],
    [
        'name' => 'Dashboard',
        'icon' => 'x-diamond',
        'menu' => [
            ['name' => 'App store', 'url' => (string)url('app/index')],
            ['name' => 'App plugins', 'url' => (string)url('plugin/index')],
            ['name' => 'Agent management', 'url' => (string)url('agent/index')],
            ['name' => 'Account management', 'url' => (string)url('admin/index')],
        ]
    ],
    [
        'name' => 'System admin',
        'icon' => 'info-square',
        'menu' => [
            ['name' => 'About app', 'url' => (string)url('license/index')],
        ]
    ]
];
