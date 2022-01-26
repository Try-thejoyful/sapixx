<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 
 * 用户支付配置表
 */

namespace app\common\model;
use think\Model;
use think\facade\Env;

class SystemMemberPayment extends Model{

    protected $json = ['config'];
    protected $jsonAssoc = true;

   /**
     * 获取配置参数
     * @param  array 数据
     * @return bool
     */
    public static function config(int $miniapp_id){
        $rel = self::field('config')->where(['member_miniapp_id' => $miniapp_id])->find();
        if(empty($rel)){
          return false;
        }
        $config = $rel->config;
        $config['cert_path'] = empty($config['cert_path'])? '': app()->getRuntimePath().$config['cert_path'];
        $config['key_path']  = empty($config['key_path'])? '': app()->getRuntimePath().$config['key_path'];
        return $config;
    }
}