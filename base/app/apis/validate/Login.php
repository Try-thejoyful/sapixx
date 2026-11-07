<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 小程序公共验证
 */
declare(strict_types=1);

namespace base\app\apis\validate;
use think\Validate;

class Login extends Validate
{

    protected $rule = [
        'code' => 'require|length:32',
        'get' => 'require|length:6',
        'phone' => 'require|mobile',
        'password' => 'require|min:6',
        're_password' => 'min:6|confirm:password',
        'sms' => 'require|number|length:4',
        'state' => 'require',
    ];

    protected $message = [
        'code' => '微信Code验证码丢失',
        'get' => '应用认证码不正确',
        'phone' => '手机号格式不正确',
        'password' => '登录密码必须输入',
        're_password' => '两次密码输入不一致',
        'sms' => '短信验证码不正确',
        'state' => 'STATE不能为空',
    ];

    protected $scene = [
        'password' => ['phone', 'password', 're_password'], //密码
        'phone' => ['phone', 'sms'], //短信
        'weapp' => ['code'], //小程序
        'wemp' => ['get', 'code', 'state'],  //公众号
    ];
}
