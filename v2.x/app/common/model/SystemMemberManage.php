<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 *  帐号能管理的应用
 */
namespace app\common\model;
use think\Model;

class SystemMemberManage extends Model{

    /**
     * 当前用户管理的应用ID
    * @return void
     */
    public function memberapp(){
        return $this->hasOne('SystemMemberMiniapp','id','member_miniapp_id');
    }

}