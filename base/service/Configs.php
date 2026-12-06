<?php
/**
 * @copyright 2026 https://www.sapixx.com All rights reserved.
 * @license https://www.gnu.org/licenses/gpl-3.0.txt
 * @link https://www.sapixx.com
 * @author pillar<ltmn@qq.com>
 * 跨App读取配置
 */

declare(strict_types=1);

namespace base\service;
use think\Request;
use base\model\SystemAppsConfig;
use base\model\SystemAppsClient;

class Configs
{
    /**
     * @var Request
     */
    protected $request;

    /**
     * 当前Appname
     * @var string
     */
    protected $appname;

    /**
     * 配置文件请求内缓存(键为配置文件完整路径)
     * @var array
     */
    protected static $configCache = [];

    /**
     * 构造函数
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
        if (isset($this->request->apps->app)) {
            $this->appname = $this->request->apps->app->appname;
        } else {
            $this->appname = $this->request->app ? $this->request->app->appname : app()->http->getName();
        }
    }

    /**
     * App配置
     * @param string $app Appname
     * @param string $files 配置文件name
     * @return array App配置
     */
    protected static function config(string $app, string $files): array
    {
        $path = in_array($app, SYSAPP, true) ? PATH_SYSAPP : PATH_APP;
        $module_config = $path . $app . DS . 'config' . DS . $files;
        if (isset(self::$configCache[$module_config])) {
            return self::$configCache[$module_config];
        }
        if (!is_file($module_config)) {
            return [];
        }
        return self::$configCache[$module_config] = include $module_config;
    }

    /**
     * 后台管理菜单
     * @param string $app Appname
     * @return array 后台管理菜单
     */
    public function admin(string $app = '')
    {
        return self::config($app ?: $this->appname, 'admin.php');
    }

    /**
     * Tenant management菜单
     * @param string $app Appname
     * @param string $menu 配置文件name
     * @return array Tenant management菜单
     */
    public function tenant(string $app = '', string $menu = 'tenant')
    {
        return self::config($app ?: $this->appname, $menu . '.php');
    }

    /**
     * 租户侧边栏
     * @param string $app Appname
     * @return array 租户侧边栏配置
     */
    public function siderbar(string $app = '')
    {
        return self::config($app ?: $this->appname, 'tenant_sider.php');
    }

    /**
     * App配置Message
     * @param string $app Appname
     * @return array App配置Message
     */
    public function version(string $app = '')
    {
        return self::config($app ?: $this->appname, 'version.php');
    }

    /**
     * 读取Plugin配置
     * @param string $app Appname
     * @param string $menu 配置文件name
     * @return array Plugin配置
     */
    public function plugin(string $app = '', string $menu = 'version')
    {
        $module_config = PATH_PLUGIN . $app . DS . 'config' . DS . $menu . '.php';
        if (isset(self::$configCache[$module_config])) {
            return self::$configCache[$module_config];
        }
        if (!is_file($module_config)) {
            return [];
        }
        return self::$configCache[$module_config] = include $module_config;
    }

    /**
     * 读取租户的App配置
     * @param string $title App配置标题
     */
    public function getCfg(string $title)
    {
        $config = ['storage', 'wechatsp', 'wechatpay', 'alipay'];
        if (!in_array($title, $config, true)) {
            abort(403, 'App config only supports storage|wechatsp|wechatpay|alipay');
        }
        $wechatsp = SystemAppsConfig::where(['title' => $title])->field('config')->apps()->find();
        if (empty($wechatsp) || empty($wechatsp->config)) {
            abort(403, 'Configuration not found');
        }
        return (object)$wechatsp->config;
    }

    /**
     * 读取租户的App配置
     * @param string $title
     */
    public function client(string $title)
    {
        $client = ['web', 'app', 'wechatmp', 'wechatapp', 'alipayapp', 'douyinapp'];
        if (!in_array($title, $client, true)) {
            abort(403, 'Client type only supports web|app|wechatmp|wechatapp|alipayapp|douyinapp');
        }
        $wechatsp = SystemAppsClient::where(['title' => $title])->apps()->find();
        if (empty($wechatsp)) {
            abort(403, 'Client configuration not found');
        }
        return $wechatsp;
    }
}
