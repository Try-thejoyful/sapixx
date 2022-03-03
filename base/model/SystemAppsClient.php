<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 
 * 租户应用ID管理
 */
namespace base\model;
use base\BaseModel;

class SystemAppsClient extends BaseModel
{

    protected $json      = ['config'];
    protected $jsonAssoc = true;

    /**
     * 关联应用
     */
    public function app()
    {
        return $this->hasOne('SystemApp', 'id','app_id');
    }


     /**
     * 关联判断是否应用状态
     */
    public function release()
    {
        return $this->hasOne('SystemAppsRelease', 'client_id','id');
    }   

    //应用类型
    public static function getTitleAttr($value)
    {
        $type_data = ['wechatmp'=>'微信公众号','wechatapp'=>'微信小程序','douyinapp'=>'抖音小程序','alipayapp'=>'支付宝程序','commonapp' => 'PC/H5/APP'];
        return $type_data[$value]??'commonapp';
    }

    /**
     * Logo
     * @param $value
     * @param array $data
     * @return void
     */
    public static function getLogoAttr($value,$data)
    {
        $type_data = [
            'wechatmp'  => DAMAIN.'common/img/wechatmp.svg',
            'wechatapp' => DAMAIN.'common/img/wechatapp.svg',
            'douyinapp' => DAMAIN.'common/img/douyinapp.svg',
            'alipayapp' => DAMAIN.'common/img/alipay.svg',
            'commonapp' => DAMAIN.'common/img/app.svg'
        ];
        return isset($type_data[$data['title']])?$type_data[$data['title']]:'commonapp';
    }

   /**
     * 获取配置参数
     * @param  string $title
     * @return bool
     */
    public static function configs(string $title){
        return self::apps()->where(['title' => $title])->find();
    }

    /**
     * 编辑修改
     * @param $param
     * @return void
     */
    public static function edit($param){
        $data['appid']  = $param['appid'];
        $data['secret'] = $param['secret'];
        $data['token']  = $param['token']; 
        $rel = self::apps()->where(['title' => $param['title']])->find();
        if($rel){
            $data['id'] = $rel->id;
            SystemAppsClient::update($data);
        }else{
            $data['title']      = $param['title'];
            $data['apps_id']    = $param['apps_id'];
            $data['app_id']     = $param['app_id'];
            $data['api_id']     = uuid(0,true,'SAPIXX');
            $data['api_secret'] = uuid(2);
            SystemAppsClient::create($data);
        }
    }
}