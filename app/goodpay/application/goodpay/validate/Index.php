<?php
/**
 * 普通商户
 */
namespace app\goodpay\validate;
use think\Validate;

class Index extends Validate{

    protected $rule = [
        'mchid'        => 'require|integer',
        'total_fee'    => 'require|float',
        'notify_url'   => 'require',
        'redirect_url' => 'require',
        'name'         => 'require',
        'order_no'     => 'require',
        'app_id'       => 'require',
    ];

    protected $message = [
        'mchid'        => '商户ID不能为空',
        'total_fee'    => '付款金额不能为空',
        'notify_url'   => '回调地址不能为空',
        'redirect_url' => '跳转地址不能为空',
        'name'         => '标题不能为空',
        'order_no'     => '订单号不能为空',
        'app_id'       => 'appId不能为空',
    ];

    protected $scene = [
        'dopay' => ['mchid','total_fee','notify_url','redirect_url','name','order_no'],
        'dopay_native' => ['mchid','total_fee','notify_url','name','order_no'],
    ];
}