<?php
return [
    [
        'name' => '微信支付',
        'icon' => 'weixinzhifu',
        'menu' => [
            ['name' => '小微商户','url' => url('goodpay/store/index',['is_types' => 1])],
            ['name' => '普通商户','url' => url('goodpay/store/index',['is_types' => 2])],
        ]
    ],
    [
        'name' => '业务管理',
        'icon' => 'jingpincaiji',
        'menu' => [
            ['name' => '广告管理','url' => url('goodpay/advert/index')],
        ]
    ],
    [
        'name' => '财务管理',
        'icon' => 'chuzhijine',
        'menu' => [
            ['name' => '财务明细','url' => url('goodpay/bill/index')],
        ]
    ],
];
