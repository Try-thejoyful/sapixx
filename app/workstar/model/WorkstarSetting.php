<?php
/**
 * 这不是一个自由软件,未经本公司（安阳布朗斯通网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.apixx.cn/apixx/article/apps.html
 * @link https://www.sapixx.com
 * @todo 系统设置
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarSetting extends BaseModel
{

    /**
     * 获取配置
     */
    public static function setting(){
        $info = WorkstarSetting::apps()->find();
        return $info ? $info->config : [];
    }
}
