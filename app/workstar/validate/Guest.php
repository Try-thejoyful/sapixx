<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo  客户管理
 */
namespace app\workstar\validate;
use think\Validate;

class Guest extends Validate{

    protected $rule = [
        'id'        => 'require|integer',
        'uid'       => 'require|integer',
        'title'     => 'require',
        'liaison'   => 'require',
        'address'   => 'require',
        'telphone'  => 'require|mobile',
        'latitude'  => 'require',
        'longitude' => 'require',
        'types'     => 'require|integer',
        'level'     => 'require',
        'sign_date' => 'require|date',
    ];

    protected $message = [
        'id'               => '访问路径不正确',
        'uid'              => '未找到客户微信信息',
        'title'            => '客户名称必须填写',
        'liaison'          => '联系人必须填写',
        'address'          => '联系地址必须填写',
        'telphone.require' => '联系电话必须填写',
        'telphone.mobile'  => '手机号输入错误',
        'latitude'         => '必须选择经纬度',
        'longitude'        => '必须选择经纬度',
        'types'            => '主体类型必须选择',
        'level'            => '客户级别必须填写',
        'sign_date'        => '签单日期必须填写',
    ];

    protected $scene = [
        'edit' => ['id','uid','title','liaison','address','telphone','latitude','longitude','types','level','sign_date'],
        'sale' => ['id']
    ];
}