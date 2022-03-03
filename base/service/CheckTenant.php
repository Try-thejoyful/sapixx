<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 租户登录管理
 */

namespace base\service;

use think\facade\Cookie;
use think\facade\Request;
use base\model\SystemTenant;
use base\model\SystemApps;
use code\Code;

class CheckTenant
{

    /**
     * 租户Session名称
     * @var string
     */
    protected $tenant_name = 'sapixx_tenant';

    /**
     * 租户数据秘钥
     * @var string
     */
    protected $tenant_key  = 'sapixx_tenant_key';
    
    /**
     * 租户当前管理的应用
     * @var string
     */
    protected $apps_name   = 'sapixx_tenant_apps';

    /**
     * 租户应用秘钥
     * @var string
     */
    protected $apps_key    = 'sapixx_apps_key';

    /**
     * 构造方法
     * @access public
     * @param  App  $app  应用对象
     */
    public function __construct()
    {
        $this->tenant_key = uuid(4,false,Request::host(true)."sapixx_tenant_key");
        $this->apps_key   = uuid(4,false,Request::host(true)."sapixx_apps_key");
    }

    /**
     * ##########################################
     * 判断管理员是否登录
     * @access public
     * @return boolean
     */
    public function getLogin()
    {
        if (Cookie::has($this->tenant_name)) {
            $tenant_id = Code::de(Cookie::get($this->tenant_name),$this->tenant_key);
            if ($tenant_id) {
                return SystemTenant::where(['id' => $tenant_id, 'is_lock' => 0])->hidden(['password','safe_password'])->find();
            }
        }
        return false;
    }

    /**
     * 登录后台管理Session
     * @access public
     */
    public function setLogin($id)
    {
        Cookie::set($this->tenant_name,Code::en($id,$this->tenant_key),28800);
        Cookie::save();
    }

    /**
     * 退出后台管理Session
     * @access public
     */
    public function clearLogin()
    {
        Cookie::delete($this->tenant_name);
        Cookie::delete($this->apps_name);
        Cookie::save();
    }

    /**
     * 管理的应用
     *
     * @param string $param //字段名
     * @return void
     */
    public function getApps($param = '')
    {
        if (Cookie::has($this->apps_name)) {
            $weapp_id = Code::de(Cookie::get($this->apps_name),$this->apps_key);
            if ($weapp_id) {
                $apps = SystemApps::where(['id' => $weapp_id, 'is_lock' => 0])->find();
                if($apps){
                    $apps->logo = $apps->logo ?: DAMAIN."static/{$apps->app->appname}/logo.png";
                    if($param){
                        return $apps[$param];
                    }
                    return $apps;
                }
            }
        }
        return false;
    }

    /**
     * 设置管理应用信息
     * @access public
     */
    public function setApps($id)
    {
        Cookie::set($this->apps_name,Code::en($id,$this->apps_key),28800);
        Cookie::save();
    }

    /**
     * 退出管理应用
     * @access public
     */
    public function clearApps()
    {
        Cookie::delete($this->apps_name);
        Cookie::save();
    }
}
