<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 用户验证
 */
namespace app\common\validate;
use think\Validate;

class Admin extends Validate{

    protected $rule = [
        'username'         => 'require',
        'login_id'         => 'require',
        'login_password'   => 'require',
        'password'         => 'require|confirm',
        'password_confirm' => 'require',
        'about'            => 'require',
        'captcha'          => 'require|captcha',
        'id'               => 'require|number',
        //代理
        'title'            => 'require',
        'money'            => 'require|float',
        'money_app'        => 'require|integer',
        'renew_money'      => 'require|float',
        'renew_app'        => 'require|integer',
        'discount'         => 'require|integer|>=:2|<=:9',
    ];

    protected $message = [
        'id'               => '未找到用户',
        'username'         => '用户名必须填写',
        'password'         => '密码必须填写',
        'password_confirm' => '两次密码输入不一致',
        'about'            => '备注必须填写',
        'captcha'          => '验证码错误',
        'login_id'         => '用户名必须填写',
        'login_password'   => '密码必须填写',
        //代理
        'title'            => '名称必须填写',
        'money'            => '开通费用必须填写',
        'money_app'        => '首充赠送必须填写',
        'renew_money'      => '续期费用必须填写',
        'renew_app'        => '续期赠送应用必须填写',
        'discount'         => '折扣必须填写,必须是2-9之间',
    ];

    protected $scene = [
        'login'    => ['login_id','login_password','captcha'],
        'edit'     => ['id','username','password','password_confirm','about'],
        'password' => ['password','password_confirm','about'],
        'agent'    => ['title','money','money_app','renew_money','renew_app','discount'],
    ];
}