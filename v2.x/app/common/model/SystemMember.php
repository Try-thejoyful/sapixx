<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 
 * 用户管理
 */

namespace app\common\model;
use app\common\model\SystemMemberMiniapp;
use app\common\facade\Alisms;
use think\Model;

class SystemMember extends Model{

    protected $autoWriteTimestamp = true;

    /**
     * 用户能管理的应用
    * @return void
     */
    public function manage(){
        return $this->hasOne('SystemMemberManage','member_miniapp_id');
    }

    /**
     * 代理身份
    * @return void
     */
    public function agent(){
        return $this->hasOne('SystemAgent','id','agent_id');
    }


    /**
     * 添加编辑
     * @param  array $param 数组
     */
    public static function edit(array $param){
        $data['phone_id']    = $param['phone_id'];
        $data['username']    = $param['username'];
        $data['agent_id']    = $param['agent_id'];
        $data['login_ip']    = request()->ip();
        $data['login_time']  = time();
        if(!empty($param['password'])){
            $data['password'] = password_hash(md5($param['password']),PASSWORD_DEFAULT);
        }
        if(!empty($param['safe_password'])){
            $data['safe_password'] = password_hash(md5($param['safe_password']),PASSWORD_DEFAULT);
        }
        if(isset($param['id']) && $param['id'] > 0){
            return self::where('id',$param['id'])->update($data);
        }else{
            $data['parent_id'] = 0;
            return self::create($data);
        }
    }

    /**
     * 修改我的密码
     * @access public
     */
    public static function upDatePasspowrd(int $uid,string $safepassword){
        $data['id']       = $uid;
        $data['password'] = password_hash(md5($safepassword),PASSWORD_DEFAULT);
        return self::update($data);
    } 

    /**
     * 更新安全密码
     * @param  array $param 更新的用户信息
     */
    public static function updateSafePasspord(int $uid,string $safepassword){
        $data['id']            = $uid;
        $data['safe_password'] = password_hash(md5($safepassword),PASSWORD_DEFAULT);
        return self::update($data);
    } 
    
    /**
     * 登录用户
     * @param  array $param 更新的用户信息
     */
    public static function login(array $param){
        $condition['phone_id'] = $param['phone_id'];
        $condition['is_lock'] = 0;
        $result = self::where($condition)->find();
        if($result){
            if(!password_verify(md5($param['login_password']),$result->getAttr('password'))) {
                return FALSE;
            }
            $result->login_ip = request()->ip();
            $result->save();
            return $result;
        }
        return FALSE;
    }

     /**
     * 用户找回密码
     * @param  array $param 更新的用户信息
     */
    public static function getPasspord(array $param){
        $condition['phone_id'] = $param['phone_id'];
        $condition['is_lock']  = 0;
        $info = self::where($condition)->find();
        if($info){
            $info->password = password_hash(md5($param['password']),PASSWORD_DEFAULT);
            $info->save();
            return true;
        }
        return false;
    }    
        
    /**
     * 验证安全密码
     * @param  int $uid 用户ID
     * @param  string $safepassword 验证的安全密码
     */
    public static function checkSafePasspord(int $uid,string $safepassword){
        $info = self::where(['id' => $uid])->find();
        if(password_verify(md5($safepassword),$info->getAttr('safe_password'))) {
            return true;
        }
        return false;
    } 
    
    /**
     * 验证登录密码
     * @param  int $uid 用户ID
     * @param  string $password 验证的安全密码
     */
    public static function checkPasspord(int $uid,string $password){
        $info = self::where(['id' => $uid])->find();
        if(password_verify(md5($password),$info->getAttr('password'))) {
            return true;
        }
        return false;
    } 

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function lock(int $id){
        $result = self::where(['id' => $id])->find();
        $result->is_lock = $result->is_lock ? 0 : 1;
        if($result->is_lock){
            SystemMemberMiniapp::where(['member_id' => $id])->update(['is_lock' => 1]);
        }
        return $result->save();
    } 

    /**
     * 锁定用户
     * @param integer $id
     */
    public static function lockConfig(int $id){
        $result = self::where(['id' => $id])->find();
        $result->lock_config = $result->lock_config ? 0 : 1;
        return $result->save();
    } 

    /**
     * 查询账号金额够不够
     * @param int $member_id
     * @param float $sellMoeny
     * @return void
     */
    public static function moneyJudge($id,$sellMoeny){
        $bank = self::where(['id' => $id])->find();
        if($bank){
            if($bank->money >= $sellMoeny){
                return false;
            }
        }
        return true;
     }
 
     /**
      * 增加金额
      * @param int $member_id
      * @param float $money
      * @return void
      */
     public static function moneyUpdate($id,$money){
         $bank = self::where(['id' => $id])->find();
         if ($bank) {
             $bank->money       = ['inc',$money];
             $bank->update_time = time();
             return $bank->save();
         }
         return false;
     }
}