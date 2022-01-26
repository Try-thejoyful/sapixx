<?php
/**
 * 管理菜单
 * return [
 *     [
 *         'name' => '权限组名称1',
 *         'auth' => '1,2',   //对应权限配置文件的ID编号
 *          'menu' => [
 *              ['name' =>'二级菜单','url'=> (string)url('demo/manage.index/index'),'auth' => 1],
 *              ['name' =>'二级菜单','url'=> (string)url('demo/manage.index/index'),'auth' => 2],
 *          ]
 *     ]
 * ];
 */
return [
    [
        'name' => '关于应用',
        'menu' => [
            ['name' =>'会员列表','url'=> (string)url('system/passport.user/index')],
            ['name' =>'关于应用','url'=> (string)url('system/passport.setting/index')],
        ]
    ] 
];