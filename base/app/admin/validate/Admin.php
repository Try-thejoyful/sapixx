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

class Admin extends Validate
{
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
        'id'               => 'User not found',
        'username'         => 'Username is required',
        'password'         => 'Password is required',
        'password_confirm' => 'Passwords do not match',
        'about'            => 'Remark is required',
        'captcha'          => 'Invalid verification code',
        'login_id'         => 'Username is required',
        'login_password'   => 'Password is required',
        //代理
        'title'               => 'Name is required',
        'price'               => 'Activation price is required',
        'price_gift'          => 'Activation gift amount is required',
        'recharge_price'      => 'Renewal price is required',
        'recharge_price_gift' => 'Renewal gift amount is required',
        'discount'            => 'Discount is required and must be between 2 and 9',
    ];

    protected $scene = [
        'login'    => ['login_id', 'login_password', 'captcha'],
        'edit'     => ['id', 'username', 'password', 'password_confirm', 'about'],
        'password' => ['password', 'password_confirm'],
        'agent'    => ['title', 'price', 'price_gift', 'recharge_price', 'recharge_price_gift', 'discount'],
    ];
}
