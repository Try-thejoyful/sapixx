<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 用户表
 */
namespace base\model;
use base\BaseModel;
use base\model\SystemUserRelation;

class SystemUser extends BaseModel{
   
    /**
     * 新增更新服务ID邀请码
     * @param object $data
     * @return void
     */
    public static function onAfterInsert($data)
    {
        $data->invite_code = en_invite_code($data->id);
        return $data->save(); 
    }

    /**
     * 搜索
     * @param object $query
     * @param string $value
     * @return void
     */
    public function searchKeywordAttr($query, $value){
        if(!empty($value)){
            if(validate()->isMobile($value)){
                $query->where('phone','=', $value);
            }else{
                $value = de_invite_code(strtoupper($value));
                if($value ){
                    $query->where('id','=', $value);
                }else{
                    $query->where('nickname','like','%'.$value.'%');
                }
            }
        }
    }

    /**
     * 查找邀请用户
     * @param string  $invite_code  邀请码
     */
    public static function isInvite($invite_code){
        if(empty($invite_code)){
            return;
        }
        $uid = de_invite_code(strtoupper($invite_code));
        if(empty($uid)){
            return;
        }
        $invite = self::apps()->where(['id' => $uid])->field('id')->find();
        return $invite->id ?? false;
    }
}