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
use app\common\model\SystemMemberMiniapp;

class Web{

    /** @var App */
    protected $app;

    public function __construct(App $app)
    {
        $this->app  = $app;
    }

    public function handle($request, \Closure $next){
        //当前请求方法
        $module     = app('http')->getName();
        $controller = $request->controller();
        $action     = $request->action();
        //读取站点信息
        $request->config = (object)$this->app->config->get('config');
        $request->web    = $request->config->site;
        if($module != 'common'){
            $request->weapp  = $this->getWeapp();
            if($request->weapp){
                View::assign(['weapp' => $request->weapp]);
            }
        }
        View::assign(['web' => $request->web]);
        return $next($request);
    }
    

    /**
     * 获取当前应用信息
     * @return void
     */
    protected function getWeapp()
    {
        $appid  = Request::param('app/d',0);
        if(empty($appid)){
            return false;
        }else{
            $condition['id'] = $appid;
        }
        $condition['is_lock'] = 0;
        return SystemMemberMiniapp::where($condition)->find();
    }

    public function end(\think\Response $response)
    {
        // 回调行为
    }
}