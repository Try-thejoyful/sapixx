<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo  客户管理
 */
namespace app\workstar\validate;
use think\Validate;

class Guest extends Validate{

    protected $rule = [
        'sign_date'   => 'require|date',
        'types'       => 'require|integer',
        'title'       => 'require',
        'liaison'     => 'require',
        'address'     => 'require',
        'telphone'    => 'require|mobile',
        'level'       => 'require',
    ];

    protected $message = [
        'sign_date'        => '签单日期必须填写',
        'types'            => '主体类型必须选择',
        'title'            => '客户名称必须填写',
        'liaison'          => '联系人必须填写',
        'address'          => '联系地址必须填写',
        'telphone.require' => '联系电话必须填写',
        'telphone.mobile'  => '联系电话手机号输入错误',
        'level'            => '客户级别必须填写',
    ];

    protected $scene = [
        'edit' => ['sign_date','types','title','liaison','address','telphone','level']
    ];
}