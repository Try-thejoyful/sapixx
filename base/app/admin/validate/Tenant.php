<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 用户验证
 */
declare(strict_types=1);


namespace base\app\admin\validate;

use think\Validate;

class Tenant extends Validate
{
    protected $rule = [
        'id'            => 'require|number',
        'app_id'        => 'require|number',
        'phone_id'      => 'require|mobile',
        'username'      => 'require',
        'password'      => 'min:6',
        'safe_password' => 'integer|length:6',
        'money'         => 'require|integer|>=:0',
        'lock_money'    => 'require|integer|>=:0',
    ];

    protected $message = [
        'id'                    => 'User not found',
        'app_id'                => 'No application selected',
        'phone_id.require'      => 'Phone number is required',
        'phone_id.mobile'       => 'Invalid phone number',
        'username'              => 'Username is required',
        'password'              => 'Password must be at least 6 characters',
        'safe_password'         => 'Security password must be exactly 6 digits',
        //Top-up余额
        'money.require'         => 'Top-up amount is required',
        'money.integer'         => 'Top-up amount must be an integer',
        'money.>='              => 'Top-up amount must be greater than 0',
        //赠送金额
        'lock_money.require'    => 'Top-up amount is required',
        'lock_money.integer'    => 'Top-up amount must be an integer',
        'lock_money.>='         => 'Top-up amount must be greater than 0',
    ];

    protected $scene = [
        'edit'      => ['id','username','phone_id','password','safe_password'],
        'recharge'  => ['lock_money','money'],
    ];
}
