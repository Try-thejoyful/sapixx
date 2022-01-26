<?php
return [
    [
        'name' => '客户管理',
        'icon' => 'my_icon',
        'menu' => [
            ['name' => '客户应用','url' => (string)url('system/admin.actapp/index')],
            ['name' => '客户列表','url' => (string)url('system/admin.member/index')],
        ]
    ],
    [
        'name' => '平台管理',
        'icon' => 'my_icon',
        'menu' => [
            ['name' => '应用管理','url' => (string)url('system/admin.miniapp/index')],
            ['name' => '代理级别','url' => (string)url('system/admin.agent/index')],
            ['name' => '管理员','url' => (string)url('system/admin.user/index')],
        ]
    ]
];
