<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 跨应用读取配置
 */

namespace base\service;
use think\Request;

class AppConfig
{

    /** 
     * @var Request 
     */
    protected $request;
    protected $appname;


    public function __construct(Request $request)
    {
        $this->request = $request;
        //判断是否租户端
        if(isset($this->request->apps->app)){
            $this->appname = $this->request->apps->app->appname;
        }else{
            $this->appname = $this->request->app ? $this->request->app->appname : app('http')->getName();
        }
    }

    /**
     * 后台管理菜单
     * @return json
     */
    public function admin(string $app = '')
    {
        return self::getConfig($app?:$this->appname,'admin.php');
    }

    /**
     * 租户管理菜单
     * @return json
     */
    public function tenant(string $app = '')
    {
        return self::getConfig($app?:$this->appname,'tenant.php');
    }

    /**
     * 应用配置信息
     * @return json
     */
    public function version(string $app = '')
    {
        return self::getConfig($app?:$this->appname,'version.php');
    }

    /**
     * 应用配置
     * @param string $app
     * @return void
     */
    protected static function getConfig(string $app, string $files): array
    {
        $path = ($app == 'admin' or $app == 'tenant' or $app == 'index') ? PATH_SAPIXX : PATH_APP;
        $module_config = $path . $app . DS . 'config' . DS . $files;
        return is_file($module_config) ? include $module_config : [];
    }
}