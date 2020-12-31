<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * API访问全局入口控制
 */
declare (strict_types = 1);

namespace app\common\command\middleware;
use think\App;
use think\Request;
use think\Response;
use think\facade\Config;
use think\exception\HttpException;
/**
 * API解析到指定的应用
 */
class ApiRoute
{

    /** @var App */
    protected $app;

    /**
     * 应用名称
     * @var string
     */
    protected $name;

    /**
     * 应用名称
     * @var string
     */
    protected $appName;

    /**
     * 应用路径
     * @var string
     */
    protected $path;

    public function __construct(App $app)
    {
        $this->app  = $app;
        $this->name = $this->app->http->getName();
        $this->path = $this->app->http->getPath();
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
        $this->parseApi();
        return $next($request);
    }

    /**
     * 解析多应用
     * @return bool
     */
    protected function parseApi(): bool
    {
        $path = $this->app->request->pathinfo();
        $map  = $this->app->config->get('app.app_map', []);
        $deny = $this->app->config->get('app.deny_app_list', []);
        $pathinfo = explode('/', $path);
        $is_api  = trim(strtolower(reset($pathinfo))); //进入API
        if($is_api == 'api' || $is_api == 'openapi'){
            $this->app->http->setBind(false); // 自动多应用识别
            $version = trim(strtolower(next($pathinfo)?:''));
            $appName = trim(strtolower(next($pathinfo)?:'')); 
            if (isset($map[$appName])) {
                if ($map[$appName] instanceof Closure) {
                    $result  = call_user_func_array($map[$appName], [$this->app]);
                    $appName = $result ?: $appName;
                } else {
                    $appName = $map[$appName];
                }
            } elseif ($appName && (false !== array_search($appName, $map) || in_array($appName, $deny))) {
                throw new HttpException(404, 'app not exists:' . $appName);
            }elseif ($appName && isset($map['*'])) {
                $appName = $map['*'];
            }else{
                $appName = $is_api == 'openapi'?'common':$appName;
            }
            if(empty($appName)){
                throw new HttpException(404,'未找到应用路由信息');
            }
            if(empty($version)){
                throw new HttpException(404,'本找到API版本路由信息');
            }
            if(!preg_match("/^[v]\w[1-9]*$/",$version)){
                throw new HttpException(404,'API版本路由错误,仅支持:V+数字');
            }
            Config::set(['controller_layer' => 'api\\'.$version], 'route');
            $appPath = $this->path ?: $this->app->getBasePath() . $appName . DIRECTORY_SEPARATOR;
            if (is_dir($appPath)) {
                $this->setApp($appName);
                $this->app->request->setRoot('/'.$appName);
                $appPathinfo = $is_api.'/'.$version.($is_api == 'api' ? '/'.$appName : '');
                $this->app->request->setPathinfo(ltrim(substr($path,strlen($appPathinfo)),'/'));
            }else{
                throw new HttpException(404,'app not exists:'.$appName);
            }
        }
        return true;
    }


    /**
     * 设置应用
     * @param string $appName
     */
    protected function setApp(string $appName): void
    {
        $this->appName = $appName;
        $this->app->http->name($appName);
        $this->app->setAppPath($this->app->getBasePath() .$appName . DIRECTORY_SEPARATOR);
        $this->app->setRuntimePath($this->app->getRuntimePath() . $appName . DIRECTORY_SEPARATOR);  
    }
}
