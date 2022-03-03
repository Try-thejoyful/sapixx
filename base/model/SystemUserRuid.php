<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 用户ID
 */
namespace base\model;
use base\BaseModel;

class SystemUserRuid extends BaseModel{

     /**
     * 用户信息
    * @return void
     */
    public function user(){
        return $this->hasOne('SystemUser','uid','id');
    }

     /**
     * 客户端ID
    * @return void
     */
    public function client(){
        return $this->hasOne('SystemAppsClient','id','client_id');
    }
}