<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 用户验证
 */

namespace platform\admin\validate;

use think\Validate;

class Tenant extends Validate
{

    protected $rule = [
        'id'            => 'require|number',
        'app_id'        => 'require|number',
        'phone_id'      => 'require|mobile',
        'username'      => 'require',
        'password'      => 'require',
        'safe_password' => 'require|integer|length:6',
        'money'         => 'require|integer|>=:0',
        'lock_money'    => 'require|integer|>=:0',
    ];

    protected $message = [
        'id'                    => '用户未找到',
        'app_id'                => '您的应用没有选择',
        'phone_id.require'      => '手机号不能空',
        'phone_id.mobile'       => '手机号不正确',
        'username'              => '用户名必须填写',
        'password'              => '密码必须填写',
        'safe_password.require' => '请输入安全密码',
        'safe_password.integer' => '安全密码只能输入6位数字',
        'safe_password.length'  => '安全密码只能输入6位数字',
        //充值余额
        'money.require'         => '充值金额必须填写',
        'money.integer'         => '充值金额必须是整数',
        'money.>='              => '充值金额必须大于00元',
        //赠送金额
        'lock_money.require'    => '充值金额必须填写',
        'lock_money.integer'    => '充值金额必须是整数',
        'lock_money.>='         => '充值金额必须大于00元',
    ];

    protected $scene = [
        'edit'      => ['id','username','phone_id'],
        'recharge'  => ['lock_money','money'],
    ];
}
