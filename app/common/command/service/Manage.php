<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 用户管理切换Cookie事件
 */
namespace app\common\command\service;
use think\facade\Cookie;
use app\common\model\SystemMember;
use app\common\model\SystemMemberMiniapp;

class Manage{

    const manage_cookie_name   = 'sapixx';
    const manage_key           = 'sapixx_manage';
    const weapp_cookie_name    = 'webapp';
    const webapp_key           = 'sapixx_manage_weapp';
    
    /**
     * ##########################################
     * 判断管理员是否登录
     * @access public
     * @return boolean
     */
    public function getLogin(){
         if(Cookie::has(self::manage_cookie_name)){
            $member_id = app('strcode')->deCode(Cookie::get(self::manage_cookie_name),self::manage_key);
            if($member_id){
                return SystemMember::where(['id' => $member_id,'is_lock' => 0])->find();
            }
        }
        return false;
    }
    
    /**
     * 登录后台管理Session
     * @access public
     */
    public function setLogin($param){
        Cookie::set(self::manage_cookie_name,app('strcode')->enCode($param->id,self::manage_key),604800);
        Cookie::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearLogin(){
        Cookie::delete(self::manage_cookie_name);
        Cookie::delete(self::weapp_cookie_name);
        Cookie::save();
    }

    /**
     * 以下是当前管理小程序
     * ########################################
     * 获取管理应用信息
     * @return void
     */
    public function getWeapp(){
        if(Cookie::has(self::weapp_cookie_name)){
            $weapp_id = app('strcode')->deCode(Cookie::get(self::weapp_cookie_name),self::webapp_key);
            if($weapp_id){
                return SystemMemberMiniapp::where(['id' => $weapp_id,'is_lock' => 0])->find();
            }
        }
        return false;
    }

    /**
     * 设置管理应用信息
     * @access public
     */
    public function setWeapp($param){
        Cookie::set(self::weapp_cookie_name,app('strcode')->enCode($param->id,self::webapp_key),604800);
        Cookie::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearWeapp(){
        Cookie::delete(self::weapp_cookie_name);
        Cookie::save();
    }
}