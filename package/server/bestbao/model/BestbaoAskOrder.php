<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license     Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @author      pillar<ltmn@qq.com>
 * 知识库订单
 */
namespace app\bestbao\model;
use think\Model;

class BestbaoAskOrder extends Model{

    protected $autoWriteTimestamp = true;
    
    //栏目名称
    public function ask(){
        return $this->hasOne('BestbaoAsk','id','ask_id');
    }

}