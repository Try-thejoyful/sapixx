<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 
 * API访问全局入口控制
 */

declare(strict_types=1);

namespace base\constant;
use Closure;
use think\App;
use think\Response;
use think\Request;
use think\facade\Config;

/**
 * API解析到指定的应用
 */
class InitRoute
{

    /** @var App */
    protected $app;

    /**
     * 应用名称
     * @var string
     */
    protected $name;

    /**
     * 应用路径
     * @var string
     */
    protected $path;

    /**
     * 是否API
     * @var string
     */
    protected $isApi;

    /**
     * API版本
     * @var string
     */
    protected $version;

    /**
     * 系统应用
     * @var array
     */
    protected $sapixx  = ['admin','tenant','apis','index','install'];
    
    public function __construct(App $app)
    {
        $this->app     = $app;
        $this->path    = $this->app->request->pathinfo();
        $pathinfo      = explode('/',$this->path);
        $this->isApi   = trim(strtolower(reset($pathinfo)));
        $this->version = trim(strtolower(next($pathinfo) ?: ''));
        $this->name    = trim(strtolower(next($pathinfo) ?: ''));
    }

    /**
     * 多应用解析
     * @access public
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle($request, \Closure $next)
    {
        $this->checkInstall();
        $this->apiDomain(); 
        if ($this->isApi == 'api') {
            $this->parseAppApi();  //REST-API
        } else {
            $this->parseSysApp();  //系统应用
        }
        return $next($request);
    }

    /**
     * 解析多应用API
     * @return bool
     */
    protected function parseAppApi(): bool
    {
        if (empty($this->version) || !preg_match("/^[v]\d{1}?(\.(0|[1-9]\d?)){1,2}$/", $this->version)) {
            exitjson(404, 'API版本规则不正确,仅支持(v1.x)');
        }
        if (empty($this->name) || !is_dir($this->app->getBasePath() . $this->name . DS)) {
            exitjson(404, '未找到应用');
        }
        $method = $this->app->request->param('method/s');  //获取接口地址
        Config::set(['controller_layer' => 'api' . DS . str_replace('.', '_', $this->version)], 'route');
        $this->app->http->name($this->name);
        $this->app->request->setPathinfo($method ?: ltrim(substr($this->path, strlen($this->isApi . '/' . $this->version . '/' . $this->name)), '/'));
        return true;
    }

    /**
     * 解析系统API
     * @return bool
     */
    protected function parseSysApp(): bool
    {
        $appname = $this->isApi ?: Config::get('app.default_app');
        if(array_search($appname,$this->sapixx)){
            $is_apis = $this->setAppsPath($appname);
            if ($appname == 'apis' && $is_apis) {
                if (empty($this->version) || !preg_match('/^[A-Za-z0-9][\w|\.]*$/', $this->version)) {
                    exitjson(403, 'API版本规则错误');
                }
                $method = $this->app->request->param('method/s');  //获取接口地址
                Config::set(['controller_layer' => str_replace('.', '_', $this->version)], 'route');  //设置控制器版本目录
                $this->app->http->name($appname);
                $this->app->request->setPathinfo($method ?: ltrim(substr($this->path, strlen($appname . '/' . $this->version)), '/'));
            }
        }
        return true;
    }

    /**
     * 设置应用路径
     * @return bool
     */
    protected function setAppsPath($appname): bool
    {
        $path = PATH_SAPIXX . $appname . DS;
        if (!is_dir($path)) {
            return false;
        }
        $this->app->http->path($path); 
        Config::set(['app_namespace' => 'platform\\' . $appname], 'app'); 
        Config::set(['view_path' => $path . 'view' . DS], 'view'); 
        return true;
    }

    /**
     * 判断API域名是否正确
     * @return bool
     */
    protected function apiDomain(): bool
    {
        if ($this->isApi == 'api' || $this->isApi == 'apis') {
            $api_sub_domain = Config::get('api.api_sub_domain');
            if (!empty($api_sub_domain) && $api_sub_domain != $this->app->request->domain()) {
                exitjson(404,'当前访问非API有效域名');
            }
        }
        return true;
    }

    
    /**
     * 检查是否已经正常安装系统
     */
    private function checkInstall()
    {
        if (!file_exists(PATH_RUNTIME."install.lock")) {
            Config::set(['default_app' => 'install'],'app');
            $this->isApi = 'install';
        }
    }
}