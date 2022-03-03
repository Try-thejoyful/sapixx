<?php
/**
 * @copyright   Copyright (c) 2017 https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 基础模型
 */

namespace base;
use think\Request;

class BaseModel extends \think\Model
{

    /**
     * 小程序查询条件
     * @param integer $apps_id
     * @return void
     */
    public function scopeApps($query,int $apps_id = 0)
    {
        return $this->invoke(function (Request $request) use ($query, $apps_id) {
            $query->where('apps_id',$apps_id ?: ($request->apps->id ?? 0));
        });
    }

    /**
     * 注册用户查询条件(请确保应用表中有UID字段的时候再使用)
     * @param integer $uid
     * @return void
     */
    public function scopeUid($query, int $uid = 0)
    {
        return $this->invoke(function (Request $request) use ($query, $uid) {
            $query->where('uid', $uid ?: ($request->user->id ?? 0));
        });
    }

    /**
     * 一对一关联
     * 管理查询前台登录用户信息(请确保应用表中有UID字段的时候再使用)
     * @return void
     */
    public function user(){
        return $this->hasOne('base\model\SystemUser','id','uid')->bind(['phone','invite_code','sex','nickname','face']);;
    }
}