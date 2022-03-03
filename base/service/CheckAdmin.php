<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 后台管理切换Session事件
 */

namespace base\service;

use think\facade\Request;
use think\facade\Session;

class CheckAdmin
{

    /**
     * 管理员Session名称
     * @var string
     */
    protected $admin_session_name = 'sapixx_admin';

    /**
     * 管理员当前管理的APPID名称
     * @var string
     */
    protected $apps_session_name = 'sapixx_apps';

    /**
     * 构造方法
     * @access public
     * @param  App  $app  应用对象
     */
    public function __construct()
    {
        $this->admin_session_name = uuid(5,false,Request::host(true) . "sapixx_admin");
        $this->apps_session_name = uuid(5,false,Request::host(true) . "sapixx_apps");
    }

    /**
     * 判断管理员是否登录
     * @access public
     * @return boolean
     */
    public function getLogin()
    {
        return Session::has($this->admin_session_name) ? Session::get($this->admin_session_name) : false;
    }


    /**
     * 登录后台管理Session
     * @access public
     */
    public function setLogin($param)
    {
        Session::set($this->admin_session_name, ['username'  => $param->username,'last_login_time' =>$param->last_login_time,'last_login_ip' => $param->last_login_ip, 'id' => $param->id]);
        Session::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearLogin()
    {
        Session::delete($this->admin_session_name);
        Session::delete($this->apps_session_name);
        Session::save();
    }

    /**
     * 以下是当前管理小程序
     * ########################################
     * 获取管理应用信息
     * @return void
     */
    public function getApp()
    {
        return Session::has($this->apps_session_name) ? Session::get($this->apps_session_name) : false;
    }

    /**
     * 设置管理应用信息
     * @access public
     */
    public function setApp($param)
    {
        Session::set($this->apps_session_name,$param);
        Session::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearApp()
    {
        Session::delete($this->apps_session_name);
        Session::save();
    }
}
