<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 核销
 */
namespace app\allwin\model;
use think\Model;

class AllwinEcardUser extends Model{

    protected $pk = 'id';


    //用户
    public function user(){
        return $this->hasOne('app\common\model\SystemUser','id','uid');
    }
}