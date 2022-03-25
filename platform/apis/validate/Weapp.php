<?php
/**
 * @copyright 2022 https://www.sapixx.com All rights reserved.
 * @license (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 小程序公共验证
 */
namespace platform\apis\validate;
use think\Validate;

class Weapp extends Validate{

    protected $rule = [
        'code' => 'require|length: 32',
    ];

    protected $message = [
        'code' => '小程序登录验证信息丢失',
    ];
    
    protected $scene = [
        'login' => ['code'],
    ];
}