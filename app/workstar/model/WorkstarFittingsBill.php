<?php
/**
 * 这不是一个自由软件,未经本公司（安阳古德网络科技有限公司）授权,禁止商业使用和对代码以任何形式的再发布。
 * ============================================================================
 * @copyright Copyright (c) 2017-2030 SAPI++ All rights reserved.
 * @license https://www.sapixx.com/license.php
 * @link https://www.sapixx.com
 * @todo 备件管理
 */
namespace app\workstar\model;
use base\BaseModel;

class WorkstarFittingsBill extends BaseModel
{
   
    protected $json = ['order_cache'];

    //工单
    public function task(){
        return $this->hasOne('WorkstarTask','id','task_id');
    }

    //备件
    public function fittings(){
        return $this->hasOne('WorkstarFittings','id','fittings_id');
    }

    //工程师
    public function engineer(){
        return $this->hasOne('WorkstarEngineer','uid','engineer_id');
    }
}