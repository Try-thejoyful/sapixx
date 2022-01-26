<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (http://www.apache.org/licenses/LICENSE-2.0).
 * @link https://www.sapixx.com
 * 后台中间件
 */
namespace app\common\command\middleware;
use think\App;
use think\facade\Request;
use think\facade\View;

class Admin{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next){
        //当前请求方法
        $module     = $this->app->http->getName();
        $controller = $request->controller();
        $action     = $request->action();
        //读取站点信息
        $request->config = (object)$this->app->config->get('config');
        $request->web    = $request->config->site;
        //IP访问后台的安全权限
        if(!IS_DEBUG && !empty($request->web['safe_ip'])){
            if($request->ip() != '127.0.0.1' && !strpos($request->web['safe_ip'],$request->ip())){
                return redirect($request->domain());
            }
        }
        //不需要登录验证的页面
        $noLogin = ['common' => ['admin.Index' => ['login','logout']]];
        //如果当前访问是无需登录验证则直接返回  
        if(isset($noLogin[$module])){
            if(isset($noLogin[$module][$controller]) && in_array($action,$noLogin[$module][$controller])){
                View::assign(['web' => $request->web]);
                return $next($request);
            }
        }
        if(empty($this->app->admin->getLogin())){
            $this->app->admin->clearLogin();
            return redirect((string)url('system/admin.index/logout'));
        }
        $request->admin  = empty($this->app->admin->getLogin()) ? false : (object)$this->app->admin->getLogin();
        $request->weapp  = empty($this->app->admin->getWeapp()) ? false : (object)$this->app->admin->getWeapp();
        View::assign(['web' => $request->web,'admin' => $request->admin,'weapp' => $request->weapp,'breadcrumb' => self::breadcrumb()]);
        return $next($request);
    }

    /**
     * 面包屑
     * @return void
     */
    public function breadcrumb()
    {
        $menu = event('MenuAdmin',$this->app->http->getName());
        $breadcrumb = [];
        if(!empty($menu[0])){
            foreach ($menu[0] as $key => $value) {
                if(isset($value['menu'])){
                    foreach ($value['menu'] as $k => $v) {
                        if(!empty($v['url']) && $v['url'] == Request::baseUrl()){
                            $breadcrumb[] = ['name' => $value['name']];
                            $breadcrumb[] = $v;
                        }
                    }  
                }
            }
        }
        return $breadcrumb;
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}