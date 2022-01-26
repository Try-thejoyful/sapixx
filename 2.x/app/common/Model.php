<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 基础模型
 */
namespace app\common;
use think\Request;

class Model extends \think\Model{


    /**
     * 小程序查询条件
     * @param integer $weapp_id
     * @return void
     */
    public function scopeApp($query,int $weapp_id = 0)
    {
        return $this->invoke(function(Request $request) use($query,$weapp_id) {
            $query->where('member_miniapp_id',$weapp_id ?: ($request->weapp->id ?? 0));
        });
    }

    /**
     * 注册用户查询条件(请确保应用表中有UID字段的时候再使用)
     * @param integer $weapp_id
     * @return void
     */
    public function scopeUid($query,int $uid = 0)
    {
        return $this->invoke(function(Request $request) use ($query,$uid) {
            $query->where('uid',$uid ?: ($request->user->id ?? 0));
        });
    }


    /**
     * 一对一关联
     * 管理查询前台登录用户信息(请确保应用表中有UID字段的时候再使用)
     * @return void
     */
    public function user(){
        return $this->hasOne('app\common\model\SystemUser','id','uid')->bind(['invite_code','sex','nickname','face','phone_uid']);;
    }
}