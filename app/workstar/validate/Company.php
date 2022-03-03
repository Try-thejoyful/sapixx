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

class Company extends Validate{

    protected $rule = [
        'id'        => 'require|number',
        'title'     => 'require',
        'content'   => 'require',
        'picture'   => 'require',
        'logo'      => 'require',
        'phone'     => 'require',
        'address'   => 'require',
        'longitude' => 'require',
        'latitude'  => 'require',
        'note'      => 'require',
    ];

    protected $message = [
        'id'        => 'ID丢失',
        'title'     => '名称或标题必须填写',
        'note'      => '描述必须填写',
        'content'   => '内容必须填写',
        'picture'   => '图片必须选择',
        'logo'      => 'Logo必须上传',
        'phone'     => '公司电话必须填写',
        'address'   => '公司地址必须填写',
        'longitude' => '经纬度丢失',
        'latitude'  => '经纬度丢失',
    ];

    protected $scene = [
        'edit' => ['title', 'content', 'logo', 'phone','address', 'longitude', 'latitude'],
    ];
}