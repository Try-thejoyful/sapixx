<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 *  会员消费账单
 */
namespace base\model;
use base\BaseModel;

class SystemTenantBill extends BaseModel{

    //应用类型
    public function getStateAttr($value,$data)
    {
        return $data['money'] > 0 ? '充值':'消费';
    }
}