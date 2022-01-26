<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 用户验证
 */
namespace app\common\validate;
use think\Validate;

class User extends Validate{

    protected $rule = [
        'safepassword'      => 'require|length:6',
        'password_confirm'  => 'require|confirm:safepassword',
        'phone'             => 'require|mobile',
        'code'              => 'require|number|length:4,6',
    ];

    protected $message = [
        'safepassword.require' => '密码必须输入',
        'safepassword.length'  => '密码只能输入6位数字',
        'password_confirm'     => '密码输入不一致',
        'phone'                => '手机号错误',
        'code'                 => '验证码错误',
    ];

    protected $scene = [
        'editPassword'    => ['safepassword','password_confirm'], //管理修改登录密码
        'safepassword'    => ['safepassword'],
        'setSafePassword' => ['safepassword','password_confirm','code'], //小程序设置安全密码
        'getphone'        => ['phone'],
        'bindphone'       => ['phone','code'],
    ];
}