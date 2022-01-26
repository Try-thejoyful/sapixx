<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 
 * 会员管理 
 */
namespace app\common\model;
use think\Model;

class SystemMiniapp extends Model{

    protected $json = ['style_pic','price'];
    protected $jsonAssoc = true;

    // 应用类型
    public function getTypesTextAttr($value,$data)
    {
        $status = ['mp'=>'公众号','program'=>'小程序','app'=>'轻应用','mp_program'=>'微应用','mp_program_app'=>'全平台'];
        return $status[$data['types']];
    }

    //应用类型
    public function getOpenappAttr($value,$data)
    {
        $status = [0 => '扫码授权',1=>'自助配置'];
        return $status[$data['is_openapp']];
    }   

    //应用类型
    public function getDiyappAttr($value,$data)
    {
        $status = [0 => '公共应用',1=>'专属定制'];
        return $status[$data['is_diyapp']];
    }   

    
    public function getlockTextAttr($value,$data)
    {
        $status = [0 => '正常',1 => '锁定'];
        return $status[$data['is_lock']];
    }   

    /**
     * 管理小程序
     * @param  array $param 
     */
    public static function edit(array $param){
        $data['types']         = $param['types'];
        $data['title']         = $param['title'];
        $data['style_pic']     = $param['style_pic'];
        $data['version']       = $param['version'];
        $data['expire_day']    = $param['expire_day'];
        $data['price']         = $param['price'];
        $data['is_diyapp']     = $param['is_diyapp'];
        $data['is_wechat_pay'] = $param['is_wechat_pay'];
        $data['is_alipay_pay'] = $param['is_alipay_pay'];
        $data['is_openapp']    = $param['is_openapp'];
        $data['template_id']   = $param['template_id'];
        $data['describe']      = $param['describe'];
        $data['content']       = $param['content'];
        $data['update_time']   = time();
        if(isset($param['id']) && $param['id'] > 0){
            $data['id'] = $param['id'];
            return self::update($data);
        }else{
            $data['miniapp_dir'] = $param['miniapp_dir'];
            $data['create_time'] = time();
            if(isset($param['is_manage'])){
                $data['is_manage'] = $param['is_manage'];
            }
            return self::create($data);
        }
    }

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function locks(int $id){
        $result = self::where(['id' => $id])->find();
        $result->is_lock  = $result->is_lock == 1 ? 0 : 1;
        return $result->force()->save();
    } 
}