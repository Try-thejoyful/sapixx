<?php
/**
 * types 应用类型 参数：mp、mp_program_app、mp_program、app、program
 * is_openapp 开发平台应用  0、1
 * is_manage  启用总平台管理  0、1
 * version    应用版本好  0、1
 * is_wechat_pay 微信支付  0、1
 * is_alipay_pay 支付宝支付  0、1
 * name 应用名称
 * describe 应用描述
 */
return [
    'types'         => 'program',  //mp、mp_program_app、mp_program、app、program
    'version'       => '1.4.0',
    'name'          => '售后宝',
    'describe'      => "帮助售后服务部门通过精准工单管理、价格监管、自动费用结算等功能减少售后服务管理漏洞，让员工提高效率，更好的服务于客户。",
    'is_openapp'    => 0,
    'is_manage'     => 0,
    'is_wechat_pay' => 1,
    'is_alipay_pay' => 0
];
