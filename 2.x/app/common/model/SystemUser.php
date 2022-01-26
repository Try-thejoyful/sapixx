<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 
 * 用户表
 */
namespace app\common\model;
use app\common\Model;
use app\common\model\SystemUserLevel;

class SystemUser extends Model{
    
    /**
     * 新增更新服务ID
     * @param [type] $data
     * @return void
     */
    public static function onAfterInsert($data)
    {
        $data->invite_code = en_code($data->id);
        return $data->save();
    }

    //搜索
    public function searchTitleAttr($query, $value, $data){
        if(!empty($value)){
            if(validate()->isMobile($value)){
                $query->where('phone_uid','=', $value);
            }else{
                $query->where('nickname','like','%'.$value.'%');
            }
        }
    }

    /**
     * 判断是否邀请用户
     * @param integer $uid 当前用户ID
     * @param string  $code    邀请码
     * @return int    邀请用户ID
     */
    public static function isInvite($invite_code){
        if(empty($invite_code)){
            return;
        }
        $uid = de_code(strtoupper($invite_code));
        if(empty($uid)){
            return;
        }
        $is_invite = self::where(['id' => $uid])->field('id')->find();
        return $is_invite->id ?? 0;
    }

    /**
     * 通过微信注册或更新
     * @param array $wechat
     * @param int $is_miniapp 0小程序  1公众号
     * @return 成功后返回用户的ID
     */
    public static function wechatReg(array $wechat,$is_miniapp = true){
        //查询用户类型
        $condition['member_miniapp_id'] = $wechat['miniapp_id'];
        if($is_miniapp){
            $condition['miniapp_uid']   = $wechat['miniapp_uid'];
        }else{
            $condition['official_uid']  = $wechat['official_uid'];
        }
        $info = self::where($condition)->find();
        $data = [];
        if(empty($info)){
            if($is_miniapp){
                $data['session_key']   = $wechat['session_key'];
            }
            $data['member_miniapp_id'] = $wechat['miniapp_id'];
            $data['nickname']          = $wechat['nickname'];
            $data['face']              = $wechat['avatar'];
            $data['sex']               = $wechat['sex'];
            $data['official_uid']      = $wechat['official_uid'];
            $data['miniapp_uid']       = $wechat['miniapp_uid'] ?: '';
            $data['wechat_uid']        = $wechat['wechat_uid'] ?: '';
            $data['update_time']       = time();
            $data['login_time']        = time();
            $data['login_ip']          = request()->ip();
            //在小程序端登录,如果登录的时候读取到了official_uid则判断时候有official_uid有就更新关联
            if($is_miniapp && !empty($data['official_uid'])){ 
                $official_info = self::where(['member_miniapp_id' => $wechat['miniapp_id'],'official_uid' => $data['official_uid']])->find();
                if($official_info){
                    $official_info->miniapp_uid = $data['miniapp_uid'];
                    $official_info->session_key = $data['session_key'];
                    $official_info->save();
                    return $official_info;
                }
            }
            //创建新用户
            $rel = self::create($data);
            if($rel){
                if(!empty($wechat['invite_code'])){ //创建邀请欢喜
                    $is_invite = self::isInvite($wechat['invite_code']);
                    if($is_invite){
                        SystemUserLevel::addLevel($rel->id,$is_invite);
                    }
                }
            }
            return $rel;
        }else{
            $info->nickname     = $wechat['nickname'];
            $info->face         = $wechat['avatar'];
            $info->login_time   = time();
            $info->login_ip     = request()->ip();
            if(!empty($wechat['session_key'])){
                $info->session_key  = $wechat['session_key'];
            }
            if($is_miniapp && !empty($wechat['official_uid'])){
                $info->official_uid = $wechat['official_uid'];
            }
            $info->save();
            return $info;
        }
    }

    /**
     * 更新安全密码
     * @param  array $param 更新的用户信息
     */
    public static function updateSafePasspord(int $uid,string $safepassword){
        $data['safe_password'] = password_hash(md5($safepassword),PASSWORD_DEFAULT);
        return SystemUser::where(['id' => $uid])->update($data);
    } 

    /**
     * 修改登录密码
     * @access public
     */
    public function upDatePasspowrd(int $uid,string $password){
        $data['password'] = password_hash(md5($password),PASSWORD_DEFAULT);
        return SystemUser::where(['id' => $uid])->update($data);
    } 

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function lock(int $appid,int $id){
        $result = self::where(['member_miniapp_id' => $appid,'id' => $id])->find();
        if($result->is_delete == 1){
            return FALSE;
        }
        $result->is_lock = $result->is_lock ? 0 : 1;
        return $result->save();
    }


    /**
     * 作废
     * @param integer $id
     */
    public static function isDelete(int $appid,int $id){
        $result = self::where(['member_miniapp_id' => $appid,'id' => $id])->find();
        if($result->is_delete == 1){
            return FALSE;
        }
        $result->is_lock      = 1;
        $result->is_delete    = 1;
        $result->phone_uid    = '';
        $result->wechat_uid   = '';
        $result->official_uid = '';
        $result->miniapp_uid  = '';
        return $result->save();
    }
}