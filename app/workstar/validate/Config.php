<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 公司名片
 */
namespace app\workstar\validate;
use think\Validate;

class Config extends Validate{

    protected $rule = [
        'id'         => 'require|number',
        'memberCode' => 'require',
        'apiKey'     => 'require',
        'deviceNo'   => 'require',
    ];

    protected $message = [
        'id'         => 'ID丢失',
        'memberCode' => '商户编号必须填写',
        'apiKey'     => 'API密钥必须填写',
        'deviceNo'   => '终端编号必须填写',
    ];

    protected $scene = [
        'edit' => ['memberCode', 'apiKey', 'deviceNo'],
    ];
}