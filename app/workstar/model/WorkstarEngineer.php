<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 工程师
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarEngineer extends BaseModel{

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
            $query->where('title|phone','like',  '%'.$value .'%');
        }
    }


    //员工身份
    public function getLevelTextAttr($value,$data)
    {
        $status = ['工程师','派单员','审单员','管理员'];
        return $status[$data['level']];
    }

    /**
     * 判断是否有权限
     * @param integer $uid
     * @param integer $level
     * @return array
     */
    public static function isAuth(int $uid,int $level = 1)
    {
        $rel =  WorkstarEngineer::where([['uid','=',$uid],['level','>=',$level]])->find();
        return empty($rel) ? false : true;
    }


    public function Task(){
        return $this->hasOne('WorkstarTask','engineer_id','uid');
    }
}