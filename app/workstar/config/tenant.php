<?php
/**
 * 租户端管理菜单
 */
return [
    [
        'name' => '工单中心',
        'icon' => 'archive',
        'menu' => [
            ['name' => '工单管理', 'url' => (string)url('workstar/task/index')],
            ['name' => '工单归档', 'url' => (string)url('workstar/task/over')],
        ]
    ],
    [
        'name' => '客户信息',
        'icon' => 'person-bounding-box',
        'menu' => [
            ['name' => '客户列表','url'  => (string)url('workstar/guest/index')],
            ['name' => '客户产品','url'  => (string)url('workstar/sale/index')]
        ]
    ],
    [
        'name' => '备件管理',
        'icon' => 'thunderbolt',
        'menu' => [
            ['name' => '备件列表','url'  => (string)url('workstar/fittings/index')],
            ['name' => '使用记录','url'  => (string)url('workstar/fittings/bill')],
        ]
    ],
    [
        'name' => '产品管理',
        'icon' => 'bag',
        'menu' => [
            ['name' => '产品列表','url'  => (string)url('workstar/product/index')],
            ['name' => '产品品牌','url'  => (string)url('workstar/brand/index')],
            ['name' => '产品类型','url'  => (string)url('workstar/category/index')],
        ]
    ],
    [
        'name' => 'App配置',
        'icon' => 'hdd-stack',
        'menu' => [
            ['name' => '服务项目','url'  => (string)url('workstar/items/index')],
            ['name' => '服务方式','url'  => (string)url('workstar/method/index')],
            ['name' => '员工管理', 'url' => (string)url('workstar/engineer/index')],
            ['name' => 'App配置', 'url' => (string)url('workstar/config/setting')],
            ['name' => '打印配置', 'url' => (string)url('workstar/config/index')],
        ]
    ]
];