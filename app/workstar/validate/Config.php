<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 公司名片
 */
namespace app\workstar\validate;
use think\Validate;

class Config extends Validate{

    protected $rule = [
        'id'           => 'require|number',
        'memberCode'   => 'require',
        'apiKey'       => 'require',
        'deviceNo'     => 'require',
        'is_any'       => 'require|integer|min:0|max:1',
        'is_multiple'  => 'require|integer|min:0|max:1',
        'overtime'     => 'require|integer|min:0|max:168',
        'notice_type'  => 'array|inArrays:email,sms,wechat,wecom,dingtalk,feishu',
        'notice'       => 'array|inArrays:success,finish,change,arrear_uid,arrear_guest,engineer_new,engineer_self,engineer_syn,engineer_exp'
    ];


    protected $message = [
        'id'           => 'ID丢失',
        'memberCode'   => '商户编号必须填写',
        'apiKey'       => 'API密钥必须填写',
        'deviceNo'     => '终端编号必须填写',
        'is_any'       => '匿名工单设置不正确',
        'is_multiple'  => '并行工单设置不正确',
        'overtime'     => '超时事件,仅运行0-168小时之间',
        'notice_type'  => '通知方式类型不正确',
        'notice'       => '通知发布人或工程师选择不正确',
    ];

    protected $scene = [
        'edit' => ['memberCode', 'apiKey', 'deviceNo'],
        'setting' =>['is_any','is_multiple','overtime','notice_type','notice']
    ];

    /**
     * 设置数组是否在范围内
     * @param mixed $value
     * @param string $rule
     * @param array $data
     * @return bool
     */
     protected function inArrays(mixed $value, string $rule, array $data  =[]): bool
     {
        if(empty($value)) return true;
        $rules = explode(',',$rule);
        foreach ($value as $item) {
            if(!in_array($item,$rules)){
                return false;
            }
        }
        return true;
     }
}