<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台管理切换Cookie事件
 */
namespace app\common\command\service;
use think\facade\Session;

class Admin{

    const admin_session_name    = 'sapixx_admin';
    const weapp_session_name    = 'sapixx_weapp';

    /**
     * ##########################################
     * 判断管理员是否登录
     * @access public
     * @return boolean
     */
    public function getLogin(){
        return Session::has(self::admin_session_name) ? Session::get(self::admin_session_name) : false;
    }

    
    /**
     * 登录后台管理Session
     * @access public
     */
    public function setLogin($param){
        Session::set(self::admin_session_name,['username'  => $param->username,'id' => $param->id]);
        Session::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearLogin(){
        Session::delete(self::admin_session_name);
        Session::delete(self::weapp_session_name);
        Session::save();
    }

    /**
     * 以下是当前管理小程序
     * ########################################
     * 获取管理应用信息
     * @return void
     */
    public function getWeapp(){
        return Session::has(self::weapp_session_name) ? Session::get(self::weapp_session_name) : false;
    }

    /**
     * 设置管理应用信息
     * @access public
     */
    public function setWeapp($param){
        Session::set(self::weapp_session_name,$param);
        Session::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearWeapp(){
        Session::delete(self::weapp_session_name);
        Session::save();
    }
}