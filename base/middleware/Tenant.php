<?php
/**
 * @copyright   Copyright (c) 2017-2030  https://www.sapixx.com All rights reserved.
 * @license Licensed (https://www.gnu.org/licenses/gpl-3.0.txt).
 * @link https://www.sapixx.com
 * @author: pillar <ltmn@qq.com>
 * 
 * 客户中间件
 */

namespace base\middleware;

use think\App;
use think\facade\Request;
use think\facade\View;

class Tenant
{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next)
    {
        //读取站点信息
        $request->config  = (object)$this->app->config->get('config');
        $request->configs = (object)$this->app->config->get('version');
        $request->web     = $request->config->site;
        //当前请求方法
        $module     = strtolower(trim($this->app->http->getName()));
        $controller = strtolower(trim($request->controller()));
        $action     = strtolower(trim($request->action()));
        //不需要登录验证的页面
        $noLogin = ['tenant' => ['index' => ['login','register','logout','forgot','getsms','getphonesms']]];
        //如果当前访问是无需登录验证则直接返回
        if (isset($noLogin[$module])) {
            if (isset($noLogin[$module][$controller]) && in_array($action, $noLogin[$module][$controller])) {
                View::assign(['web' => $request->web,'configs' => (array)$request->configs]);
                return $next($request);
            }
        }
        if (empty($this->app->tenant->getLogin())) {
            $this->app->tenant->clearLogin();
            return redirect((string)url('tenant/index/login'));
        }
        $request->tenant = $this->app->tenant->getLogin();
        $request->apps   = $this->app->tenant->getApps();
        View::assign(['tenant' => $request->tenant, 'apps' => $request->apps,'web' => $request->web,'configs' => (array)$request->configs,'breadcrumb' => $this->breadcrumb()]);
        return $next($request);
    }

    /**
     * 面包屑
     * @return void
     */
    public function breadcrumb()
    {
        $menu = $this->app->configs->tenant($this->app->http->getName());
        $breadcrumb = [];
        foreach ($menu as $value) {
            if (isset($value['menu'])) {
                foreach ($value['menu'] as $v) {
                    if (!empty($v['url']) && $v['url'] == Request::baseUrl()) {
                        $breadcrumb[] = ['name' => $value['name']];
                        $breadcrumb[] = $v;
                    }
                }
            }
        }
        //前面追加
        if(!empty($breadcrumb) && $this->app->tenant->getApps()){
            array_unshift($breadcrumb,['name'=>$this->app->tenant->getApps('title'),'icon' =>'house','url'=>(string)url('tenant/apps/index')]);
        }
        return $breadcrumb;
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}
