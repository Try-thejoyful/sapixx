<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 用户验证
 */
declare(strict_types=1);

namespace base\app\apis\validate;
use think\Validate;

class User extends Validate{

    protected $rule = [
        'token'             => 'require|max: 25|token',
        'safepassword'      => 'require|length:6',
        'resafepassword'    => 'require|confirm:safepassword',
        'phone'             => 'require|mobile',
        'code'              => 'require|number|length:4',
    ];

    protected $message = [
        'token'                => 'Invalid data source',
        'safepassword.require' => 'Password is required',
        'safepassword.length'  => 'Password must be 6 digits',
        'resafepassword'       => 'Passwords do not match',
        'phone'                => 'Invalid phone number',
        'code'                 => 'Invalid verification code',
    ];

    protected $scene = [
        'chickPassword'   => ['safepassword'],  //检查密码
        'setSafePassword' => ['id','safepassword','resafepassword','code'],  //修改Security password
    ];
}