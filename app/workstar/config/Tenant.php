<?php
/**
 * 租户端管理菜单
 */
return [
    [
        'name' => '工单中心',
        'icon' => 'card-checklist',
        'menu' => [
            ['name' => '工单列表', 'url' => (string)url('shop/admin/index')],
            ['name' => '新建工单', 'url' => (string)url('shop/admin/index')],
            ['name' => '指派工单', 'url' => (string)url('shop/admin/index')],
            ['name' => '关闭工单', 'url' => (string)url('shop/admin/index')],
            ['name' => '归档工单', 'url' => (string)url('shop/admin/index')],
        ]
    ],
    [
        'name' => '客户信息',
        'icon' => 'person-bounding-box',
        'menu' => [
            ['name' => '客户列表','url'  => (string)url('workstar/guest/index')],
            ['name' => '客户产品','url'  => (string)url('workstar/sale/index')],
            ['name' => '一物一码','url'  => (string)url('workstar/sale/code')],
        ]
    ],
    [
        'name' => '产品管理',
        'icon' => 'bag',
        'menu' => [
            ['name' => '产品管理','url'  => (string)url('workstar/product/index')],
            ['name' => '产品品牌','url'  => (string)url('workstar/brand/index')],
            ['name' => '产品类型','url'  => (string)url('workstar/category/index')],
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
        'name' => '运营分析',
        'icon' => 'activity',
        'menu' => [
            ['name' => '工单报表','url'  => (string)url('workstar/statement/order')],
            ['name' => '员工报表','url'  => (string)url('workstar/statement/engineer')],
        ]
    ],
    [
        'name' => '服务管理',
        'icon' => 'hdd-stack',
        'menu' => [
            ['name' => '服务项目','url'  => (string)url('workstar/items/index')],
            ['name' => '服务方式','url'  => (string)url('workstar/method/index')],
            ['name' => '员工管理', 'url' => (string)url('workstar/engineer/index')],
        ]
    ]
];