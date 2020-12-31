<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 
 *  会员消费账单
 */
namespace app\common\model;
use think\Model;

class SystemMemberBill extends Model{

    protected $autoWriteTimestamp = true;

    //应用类型
    public function getStateAttr($value,$data)
    {
        return $data['money'] > 0 ? '充值':'消费';
    }
}