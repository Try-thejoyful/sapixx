<?php
/**
 * types 应用类型 参数：mp、mp_program_app、mp_program、app、program
 * version    应用版本好
 * name 应用名称
 * describe 应用描述
 * is_openapp 开发平台应用  0平台、1独立
 * is_manage  启用总平台管理  0关闭1启用
 * is_wechat_pay 微信支付  0、1
 * is_alipay_pay 支付宝支付  0、1
 */
return [
    'types'         => 'mp_program',  //mp、mp_program_app、mp_program、app、program
    'version'       => '1.0.5',
    'name'          => '云收银台',
    'describe'      => "提供基于微信普通服务商模式的第四方支付接入服务、让个人也有自己的收款平台，方便安全快捷,安全保障全部走微信和支付官方通道。",
    'is_openapp'    => 0,
    'is_manage'     => 1,
    'is_wechat_pay' => 1,
    'is_alipay_pay' => 0,
];