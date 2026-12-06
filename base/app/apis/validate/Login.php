<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * Mini Program公共验证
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
        'code' => 'WeChat code is missing',
        'get' => 'Incorrect application auth code',
        'phone' => 'Invalid phone number format',
        'password' => 'Login password is required',
        're_password' => 'Passwords do not match',
        'sms' => 'Incorrect SMS captcha',
        'state' => 'STATE cannot be empty',
    ];

    protected $scene = [
        'password' => ['phone', 'password', 're_password'], //密码
        'phone' => ['phone', 'sms'], //短信
        'weapp' => ['code'], //Mini Program
        'wemp' => ['get', 'code', 'state'],  //Official Account
    ];
}
