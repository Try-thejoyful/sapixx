<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户验证
 */
declare(strict_types=1);


namespace base\app\tenant\validate;

use think\Validate;

class User extends Validate
{
    protected $rule = [
        'password'     => 'require|length:6,18',
        'safepassword' => 'require|number|length: 6',
        'phone'        => 'require|mobile',
        'code'         => 'require|number|length:4,6',
        'invite'       => 'require|alphaNum|min:4',
    ];

    protected $message = [
        'safepassword' => 'Password must be 6 digits',
        'password'     => 'Password must be 6-18 characters',
        'phone'        => 'Invalid phone number',
        'code'         => 'Invalid verification code',
        'invite'       => 'Please enter a valid invite code',
    ];

    protected $scene = [
        'edit'         => ['phone'],
        'safepassword' => ['safepassword'],
        'password'     => ['password'],
        'invite'       => ['invite'],
    ];
}
