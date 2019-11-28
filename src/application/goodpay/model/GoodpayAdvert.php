<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 收款账单
 */
namespace app\goodpay\model;
use sign\Sign;
use think\Model;
use Yurun\Util\HttpRequest;

class GoodpayAdvert extends Model{
    
    protected $autoWriteTimestamp = true;
    protected $pk     = 'id';
    protected $table  = 'ai_goodpay_advert';

    
    public function store(){
        return $this->hasOne('GoodpayStore','id','store_id');
    }

    public function member(){
        return $this->hasOne('app\common\model\Member','id','member_id');
    }

}