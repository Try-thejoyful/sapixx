<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 用户验证
 */
namespace app\common\validate;
use think\Validate;

class Member extends Validate{

    protected $rule = [
        'id'                   => 'require|number',
        'miniapp_id'           => 'require|number',
        'phone_id'             => 'require|mobile',
        'username'             => 'require',
        'login_password'       => 'require',
        'login_safe_password'  => 'require|integer|length:6',
        'password'             => 'require|confirm:password_confirm',
        'password_confirm'     => 'require',
        
        'safe_password'         => 'require|integer|length: 6',
        'safe_password'         => 'require|confirm:safe_password_confirm',
        'safe_password_confirm' => 'require|integer|length: 6',
        'captcha'               => 'require|captcha',
        'sms_code'              => 'require',
        //帐号充值
        'money'                 => 'require|integer|>=: 1',
        'paytype'               => 'require|integer',
    ];

    protected $message = [
        'id'                          => '用户未找到',
        'miniapp_id'                  => '您的应用没有选择',
        'phone_id.require'            => '手机号不能空',
        'phone_id.mobile'             => '手机号不正确',
        'username'                    => '用户名必须填写',
        'login_password'              => '请输入登录密码',
        'login_safe_password'         => '请输入安全密码',
        'login_safe_password.integer' => '安全密码只能输入6位数字',
        'login_safe_password.length'  => '安全密码只能输入6位数字',
        'password'                     => '密码必须填写,输入密码不一致',
        'password_confirm'             => '两次密码输入不一致',
        'safe_password.require'        => '请输入安全密码',
        'safe_password.integer'        => '安全密码只能输入6位数字',
        'safe_password.length'         => '安全密码只能输入6位数字',
        'safe_password.confirm'         => '两次密码输入不一致',
        'safe_password_confirm.integer' => '安全密码只能输入6位数字',
        'safe_password_confirm.length'  => '安全密码只能输入6位数字',
        'captcha'                      => '验证码错误,点击更换新的验证码',
        'sms_code'                     => '短信验证码必须填写',
        //账号充值
        'money.require'                => '充值金额必须填写',
        'money.integer'                => '充值金额必须是整数',
        'money.>='                     => '充值金额必须大于10元',
        'paytype'                      => '请选择支付方式',
    ];

    protected $scene = [
        //管理员
        'add'          => ['username','phone_id','login_password','login_safe_password'],
        'edit'         => ['id','username','phone_id'],
        //用户
        'recharge'     => ['paytype','money'], //充值
        'phone'        => ['phone_id'], //验证手机号
        'login'        => ['captcha','phone_id','login_password'], //帐号登录
        'reg'          => ['captcha','username','phone_id','sms_code','password','password_confirm'], //帐号登录
        'getpasspord'  => ['captcha','phone_id','sms_code','password','password_confirm'], //找回密码
        'modify'       => ['id','username','phone_id','sms_code','login_safe_password'],  //修改信息
        'password'     => ['id','login_safe_password','password','password_confirm'],  //修改密码
        'safepassword' => ['id','safe_password','safe_password_confirm'],  //修改安全密码
    ];
}