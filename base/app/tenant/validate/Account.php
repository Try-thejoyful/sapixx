<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * Account management
 */
declare(strict_types=1);

namespace base\app\tenant\validate;
use think\Validate;

class Account extends Validate
{

    protected $rule = [
        'id'                    => 'require|number',
        'captcha'                =>'require|captcha',
        'sms_code'              => 'require',
        'phone_id'              => 'require|mobile',
        'username'              => 'require',
        'login_password'        => 'require|alphaDash|length:6,18',
        'edit_password'         => 'alphaDash|length:6,18',
        'password'              => 'require|alphaDash|length:6,18|confirm:repassword',
        'repassword'            => 'require',
        'safe_password'         => 'require|integer|length: 6',
        'safe_password'         => 'require|confirm:safe_password_confirm',
        'safe_password_confirm' => 'require|integer|length: 6',
        'money'                 => 'require|integer|egt:10',
        'agree'                 => 'require|=:1',
    ];

    protected $message = [
        'id'                            => 'User not found',
        'captcha'                       => 'Incorrect captcha',
        'sms_code'                      => 'Verification code is required',
        'phone_id.require'              => 'Phone number is required',
        'phone_id.mobile'               => 'Invalid phone number',
        'login_password.require'        => 'Password is required or passwords do not match',
        'login_password.length'         => 'Password must be 6-18 characters',
        'login_password.alphaDash'      => 'Password may only contain letters, numbers, _ and -',
        'edit_password.length'          => 'Password must be 6-18 characters',
        'edit_password.alphaDash'       => 'Password may only contain letters, numbers, _ and -',
        'username'                      => 'Username is required',
        'password.require'              => 'Password is required or passwords do not match',
        'password.length'               => 'Password must be at least 6 characters',
        'password.alphaDash'            => 'Password may only contain letters, numbers, _ and -',
        'repassword'                    => 'Passwords do not match',
        'safe_password.require'         => 'Please enter the security password',
        'safe_password.integer'         => 'Security password must be 6 digits',
        'safe_password.length'          => 'Security password must be 6 digits',
        'safe_password.confirm'         => 'Passwords do not match',
        'safe_password_confirm.integer' => 'Security password must be 6 digits',
        'safe_password_confirm.length'  => 'Security password must be 6 digits',
        'agree'                         => 'You have not agreed to the top-up terms',
        'money.require'                 => 'Top-up amount is required',
        'money.integer'                 => 'Top-up amount must be an integer',
        'money.egt'                     => 'Top-up amount must be greater than 10',
    ];

    protected $scene = [
        'password'     => ['login_password','password', 'repassword'],//Change password
        'safepassword' => ['sms_code','safe_password', 'safe_password_confirm'],  //修改Security password
        'recharge'     => ['money','agree'], //Top-up
        'getsms'       => ['phone_id'], //验证手机号
        'phone'        => ['sms_code','phone_id'], //修改手机号
        'edit'         => ['username'], //修改昵称     
        'register'     => ['phone_id','sms_code','password','repassword'], //修改昵称
        'login'        => ['phone_id', 'login_password','captcha'], //登录
        'subset'       => ['username','phone_id','edit_password'], //设置子帐号
    ];
}
