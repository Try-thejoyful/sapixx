<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 客户管理
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarGuest extends BaseModel
{
   
    /**
     * 工程师信息
     *
     * @return void
     */
    public function user(){
        return $this->hasOne('app\common\model\SystemUser','id','uid');
    }

    //搜索
    public function searchTitleAttr($query, $value, $data){
        if(!empty($value)){
            $query->where('title|telphone','like','%'.$value.'%');
        }
    }

    //员工身份
    public function getTypesTextAttr($value,$data)
    {
        $status = ['个人','单位','政府'];
        return $status[$data['types']];
    }

    /**
     * 新增更新服务ID
     * @param object $data
     * @return void
     */
    public static function onAfterInsert($data)
    {
        $data->number = date('Ymd-Hi').'-'.getcode(6);
        return $data->save();
    }
}