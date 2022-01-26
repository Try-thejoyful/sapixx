<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 用户优惠券购买记录
 */
namespace app\allwin\model;
use think\Model;
use think\facade\Log;

class CouponOrder extends Model{

    protected $pk = 'id';
    protected $table = 'ai_allwin_coupon_order';

}