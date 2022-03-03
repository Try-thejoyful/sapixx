<?php
/**
 * @copyright   Copyright (c) 2022 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * 小程序统一接管
 */
namespace platform\tenant\validate;
use think\Validate;

class Apps extends Validate{

    protected $rule = [
        'safepassword'  => 'require|integer|length:6',
        'title'         => 'require',
        'app_id'        => 'require',
        'about'         => 'require|length:20,70',
        'appid'         => 'require',
        'mchid'         => 'require',
        'secret'        => 'require',
        'cert'          => 'require',
        'certkey'       => 'require',
    ];

    protected $message = [
        'safe_password' => '安全密码输入错误',
        'title'         => '应用名称必填',
        'about'         => '应用简述必须在20-70个字以内',
        'app_id'        => '未找到应用商店应用',
        'appid'         => 'APPID必填',
        'mchid'         => '商户号必填',
        'secret'        => 'API密钥必填',
        'cert'          => '应用公钥Cert必填',
        'certkey'       => '应用私钥Key必填',
    ];
    
    protected $scene = [
        'edit'    => ['title','about'],
        'config'  => ['appid','secret'],
        'payment' => ['appid','mchid','secret'],
        'alipay'  => ['appid','cert','certkey'],
        'onbuy'   => ['app_id','title','about','safepassword'],
    ];
}