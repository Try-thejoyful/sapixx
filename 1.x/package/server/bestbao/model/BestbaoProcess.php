<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 订单流转表
 */
namespace app\bestbao\model;
use think\Model;

class BestbaoProcess extends Model{

    protected $autoWriteTimestamp = true;

    //绑定工程师
    public function engineer(){
        return $this->hasOne('BestbaoEngineer','id','engineer_id');
    }

}